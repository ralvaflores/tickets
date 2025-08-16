<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class LanguageController extends Controller
{
    public function __construct()
    {
        // Middleware para verificar permisos de administrador
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            $user = Auth::user();
            
            // Verificar si el usuario tiene permisos para gestionar idiomas
            if (!$user->hasAnyPermission(['system.configure', 'platform.admin']) && !$user->hasRole('administrador_plataforma')) {
                abort(403, 'No tienes permisos para gestionar idiomas.');
            }
            
            return $next($request);
        });
    }

    /**
     * Display a listing of languages.
     */
    public function index(Request $request)
    {
        $query = Language::query();

        // Filtros
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('native_name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $languages = $query->orderBy('name')->paginate(20);

        // Estadísticas
        $stats = [
            'total_languages' => Language::count(),
            'active_languages' => Language::where('is_active', true)->count(),
            'inactive_languages' => Language::where('is_active', false)->count(),
            'default_language' => Language::where('is_default', true)->first()?->name ?? 'No definido',
        ];

        return Inertia::render('Admin/Languages/Index', [
            'languages' => $languages,
            'stats' => $stats,
            'filters' => $request->only(['search', 'status']),
        ]);
    }

    /**
     * Show the form for creating a new language.
     */
    public function create()
    {
        return Inertia::render('Admin/Languages/Create');
    }

    /**
     * Store a newly created language.
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:2|unique:languages,code|alpha',
            'name' => 'required|string|max:100',
            'native_name' => 'required|string|max:100',
            'flag_emoji' => 'nullable|string|max:10',
            'is_active' => 'boolean',
            'is_default' => 'boolean',
        ]);

        // Si se marca como predeterminado, desmarcar otros idiomas
        if ($request->is_default) {
            Language::where('is_default', true)->update(['is_default' => false]);
        }

        Language::create([
            'code' => strtolower($request->code),
            'name' => $request->name,
            'native_name' => $request->native_name,
            'flag_emoji' => $request->flag_emoji,
            'is_active' => $request->is_active ?? true,
            'is_default' => $request->is_default ?? false,
        ]);

        return redirect()->route('admin.languages.index')
                       ->with('success', 'Idioma creado exitosamente.');
    }

    /**
     * Display the specified language.
     */
    public function show(Language $language)
    {
        // Cargar estadísticas del idioma
        $stats = [
            'users_count' => \App\Models\User::where('language_code', $language->code)->count(),
            'translations_count' => \App\Models\TranslationText::where('language_code', $language->code)->count(),
            'approved_translations' => \App\Models\TranslationText::where('language_code', $language->code)
                                                                 ->where('is_approved', true)->count(),
            'pending_translations' => \App\Models\TranslationText::where('language_code', $language->code)
                                                                ->where('is_approved', false)->count(),
        ];

        return Inertia::render('Admin/Languages/Show', [
            'language' => $language,
            'stats' => $stats,
        ]);
    }

    /**
     * Show the form for editing the specified language.
     */
    public function edit(Language $language)
    {
        return Inertia::render('Admin/Languages/Edit', [
            'language' => $language,
        ]);
    }

    /**
     * Update the specified language.
     */
    public function update(Request $request, Language $language)
    {
        $request->validate([
            'code' => [
                'required',
                'string',
                'size:2',
                'alpha',
                Rule::unique('languages', 'code')->ignore($language->code, 'code')
            ],
            'name' => 'required|string|max:100',
            'native_name' => 'required|string|max:100',
            'flag_emoji' => 'nullable|string|max:10',
            'is_active' => 'boolean',
            'is_default' => 'boolean',
        ]);

        // Si se marca como predeterminado, desmarcar otros idiomas
        if ($request->is_default && !$language->is_default) {
            Language::where('is_default', true)->update(['is_default' => false]);
        }

        // No permitir desactivar el idioma predeterminado
        if (!$request->is_active && $language->is_default) {
            return back()->withErrors(['is_active' => 'No se puede desactivar el idioma predeterminado.']);
        }

        $language->update([
            'code' => strtolower($request->code),
            'name' => $request->name,
            'native_name' => $request->native_name,
            'flag_emoji' => $request->flag_emoji,
            'is_active' => $request->is_active ?? true,
            'is_default' => $request->is_default ?? false,
        ]);

        return redirect()->route('admin.languages.show', $language)
                       ->with('success', 'Idioma actualizado exitosamente.');
    }

    /**
     * Remove the specified language.
     */
    public function destroy(Language $language)
    {
        // No permitir eliminar el idioma predeterminado
        if ($language->is_default) {
            return back()->withErrors(['error' => 'No se puede eliminar el idioma predeterminado.']);
        }

        // Verificar si hay usuarios usando este idioma
        $usersCount = \App\Models\User::where('language_code', $language->code)->count();
        if ($usersCount > 0) {
            return back()->withErrors(['error' => "No se puede eliminar el idioma. Hay {$usersCount} usuarios que lo utilizan."]);
        }

        // Verificar si hay traducciones en este idioma
        $translationsCount = \App\Models\TranslationText::where('language_code', $language->code)->count();
        if ($translationsCount > 0) {
            return back()->withErrors(['error' => "No se puede eliminar el idioma. Hay {$translationsCount} traducciones asociadas."]);
        }

        $language->delete();

        return redirect()->route('admin.languages.index')
                       ->with('success', 'Idioma eliminado exitosamente.');
    }

    /**
     * Toggle language active status.
     */
    public function toggleStatus(Language $language)
    {
        // No permitir desactivar el idioma predeterminado
        if ($language->is_default && $language->is_active) {
            return back()->withErrors(['error' => 'No se puede desactivar el idioma predeterminado.']);
        }

        $language->update(['is_active' => !$language->is_active]);

        $status = $language->is_active ? 'activado' : 'desactivado';
        return back()->with('success', "Idioma {$status} exitosamente.");
    }

    /**
     * Set language as default.
     */
    public function setDefault(Language $language)
    {
        // Desmarcar otros idiomas como predeterminados
        Language::where('is_default', true)->update(['is_default' => false]);
        
        // Marcar este idioma como predeterminado y activo
        $language->update([
            'is_default' => true,
            'is_active' => true,
        ]);

        return back()->with('success', 'Idioma establecido como predeterminado exitosamente.');
    }
}
