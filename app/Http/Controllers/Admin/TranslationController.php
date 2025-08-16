<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Translation;
use App\Models\TranslationText;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class TranslationController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:administrador_plataforma']);
        // Middleware para verificar permisos de traducciones
        /* $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            $user = Auth::user();
            
            // Verificar si el usuario tiene permisos para gestionar traducciones
            if (!$user->hasAnyPermission(['translations.view', 'translations.manage', 'translations.view_all'])) {
                abort(403, 'No tienes permisos para acceder a la gestión de traducciones.');
            }
            
            return $next($request);
        }); */
    }

    /**
     * Display a listing of translations.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Verificar permisos de visualización
        //if (!$user->hasAnyPermission(['translations.view', 'translations.view_all', 'translations.manage'])) {
         //   abort(403, 'No tienes permisos para ver las traducciones.');
        //}

        $query = Translation::with(['translationTexts.language', 'creator', 'updater'])
                           ->active();

        // Filtros
        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('translation_key', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $translations = $query->orderBy('category')
                             ->orderBy('translation_key')
                             ->paginate(20);

        // Obtener estadísticas
        $stats = [
            'total_translations' => Translation::active()->count(),
            'total_categories' => Translation::getCategories()->count(),
            'completion_rate' => $this->getOverallCompletionRate(),
            'pending_approvals' => TranslationText::pending()->count(),
        ];

        return Inertia::render('Admin/Translations/Index', [
            'translations' => $translations,
            'categories' => Translation::getCategories(),
            'languages' => Language::active()->get(),
            'stats' => $stats,
            'filters' => $request->only(['category', 'search']),
            'permissions' => [
                'can_create' => $user->hasPermission('translations.create') || $user->hasPermission('translations.manage'),
                'can_update' => $user->hasPermission('translations.update') || $user->hasPermission('translations.manage'),
                'can_delete' => $user->hasPermission('translations.delete') || $user->hasPermission('translations.manage'),
                'can_approve' => $user->hasPermission('translations.approve') || $user->hasPermission('translations.manage'),
                'can_translate' => $user->hasPermission('translations.translate') || $user->hasPermission('translations.manage'),
            ]
        ]);
    }

    /**
     * Show the form for creating a new translation.
     */
    public function create()
    {
        $user = Auth::user();
        
        if (!$user->hasAnyPermission(['translations.create', 'translations.manage'])) {
            abort(403, 'No tienes permisos para crear traducciones.');
        }

        return Inertia::render('Admin/Translations/Create', [
            'categories' => Translation::getCategories(),
            'languages' => Language::active()->get(),
        ]);
    }

    /**
     * Store a newly created translation.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->hasAnyPermission(['translations.create', 'translations.manage'])) {
            abort(403, 'No tienes permisos para crear traducciones.');
        }

        $request->validate([
            'translation_key' => 'required|string|max:100|unique:translations,translation_key',
            'category' => 'required|string|max:50',
            'description' => 'nullable|string|max:500',
            'texts' => 'required|array|min:1',
            'texts.*.language_code' => 'required|exists:languages,code',
            'texts.*.translated_text' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            // Crear la traducción
            $translation = Translation::create([
                'translation_key' => $request->translation_key,
                'category' => $request->category,
                'description' => $request->description,
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]);

            // Crear los textos de traducción
            foreach ($request->texts as $textData) {
                TranslationText::create([
                    'translation_id' => $translation->translation_id,
                    'language_code' => $textData['language_code'],
                    'translated_text' => $textData['translated_text'],
                    'is_approved' => $user->hasAnyPermission(['translations.approve', 'translations.manage']),
                    'translated_by' => $user->id,
                    'approved_by' => $user->hasAnyPermission(['translations.approve', 'translations.manage']) ? $user->id : null,
                    'approved_at' => $user->hasAnyPermission(['translations.approve', 'translations.manage']) ? now() : null,
                ]);
            }

            DB::commit();

            return redirect()->route('admin.translations.index')
                           ->with('success', 'Traducción creada exitosamente.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Error al crear la traducción: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified translation.
     */
    public function show(Translation $translation)
    {
        $user = Auth::user();
        
       /*  if (!$user->hasAnyPermission(['translations.view', 'translations.view_all', 'translations.manage'])) {
            abort(403, 'No tienes permisos para ver esta traducción.');
        } */

        $translation->load(['translationTexts.language', 'translationTexts.translator', 'translationTexts.approver']);

        return Inertia::render('Admin/Translations/Show', [
            'translation' => $translation,
            'languages' => Language::active()->get(),
            'permissions' => [
                'can_update' => $user->hasPermission('translations.update') || $user->hasPermission('translations.manage'),
                'can_delete' => $user->hasPermission('translations.delete') || $user->hasPermission('translations.manage'),
                'can_approve' => $user->hasPermission('translations.approve') || $user->hasPermission('translations.manage'),
                'can_translate' => $user->hasPermission('translations.translate') || $user->hasPermission('translations.manage'),
            ]
        ]);
    }

    /**
     * Show the form for editing the specified translation.
     */
    public function edit(Translation $translation)
    {
        $user = Auth::user();
        
        /* if (!$user->hasAnyPermission(['translations.update', 'translations.manage'])) {
            abort(403, 'No tienes permisos para editar traducciones.');
        } */

        $translation->load(['translationTexts.language']);

        return Inertia::render('Admin/Translations/Edit', [
            'translation' => $translation,
            'categories' => Translation::getCategories(),
            'languages' => Language::active()->get(),
        ]);
    }

    /**
     * Update the specified translation.
     */
    public function update(Request $request, Translation $translation)
    {
        $user = Auth::user();
        
        if (!$user->hasAnyPermission(['translations.update', 'translations.manage'])) {
            abort(403, 'No tienes permisos para actualizar traducciones.');
        }

        $request->validate([
            'translation_key' => [
                'required',
                'string',
                'max:100',
                Rule::unique('translations', 'translation_key')->ignore($translation->translation_id, 'translation_id')
            ],
            'category' => 'required|string|max:50',
            'description' => 'nullable|string|max:500',
        ]);

        $translation->update([
            'translation_key' => $request->translation_key,
            'category' => $request->category,
            'description' => $request->description,
            'updated_by' => $user->id,
        ]);

        return redirect()->route('admin.translations.show', $translation)
                       ->with('success', 'Traducción actualizada exitosamente.');
    }

    /**
     * Remove the specified translation.
     */
    public function destroy(Translation $translation)
    {
        $user = Auth::user();
        
        if (!$user->hasAnyPermission(['translations.delete', 'translations.manage'])) {
            abort(403, 'No tienes permisos para eliminar traducciones.');
        }

        $translation->update(['is_active' => false, 'updated_by' => $user->id]);

        return redirect()->route('admin.translations.index')
                       ->with('success', 'Traducción eliminada exitosamente.');
    }

    /**
     * Add or update translation text for a specific language.
     */
    public function updateText(Request $request, Translation $translation)
    {
        $user = Auth::user();
        
        if (!$user->hasAnyPermission(['translations.translate', 'translations.manage'])) {
            abort(403, 'No tienes permisos para traducir textos.');
        }

        $request->validate([
            'language_code' => 'required|exists:languages,code',
            'translated_text' => 'required|string',
        ]);

        $translationText = TranslationText::updateOrCreate(
            [
                'translation_id' => $translation->translation_id,
                'language_code' => $request->language_code,
            ],
            [
                'translated_text' => $request->translated_text,
                'is_approved' => false, // Requiere aprobación
                'translated_by' => $user->id,
                'approved_by' => null,
                'approved_at' => null,
            ]
        );

        return back()->with('success', 'Texto de traducción actualizado. Pendiente de aprobación.');
    }

    /**
     * Approve a translation text.
     */
    public function approveText(TranslationText $translationText)
    {
        $user = Auth::user();
        
        if (!$user->hasAnyPermission(['translations.approve', 'translations.manage'])) {
            abort(403, 'No tienes permisos para aprobar traducciones.');
        }

        $translationText->approve($user);

        return back()->with('success', 'Traducción aprobada exitosamente.');
    }

    /**
     * Reject a translation text.
     */
    public function rejectText(TranslationText $translationText)
    {
        $user = Auth::user();
        
        if (!$user->hasAnyPermission(['translations.approve', 'translations.manage'])) {
            abort(403, 'No tienes permisos para rechazar traducciones.');
        }

        $translationText->reject();

        return back()->with('success', 'Traducción rechazada.');
    }

    /**
     * Get overall completion rate.
     */
    private function getOverallCompletionRate(): float
    {
        $totalTranslations = Translation::active()->count();
        if ($totalTranslations === 0) return 0;

        $totalCompletion = Translation::active()->get()->sum(function ($translation) {
            return $translation->getCompletionPercentage();
        });

        return $totalCompletion / $totalTranslations;
    }
}
