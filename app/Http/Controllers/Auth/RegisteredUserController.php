<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\Language;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): Response
    {
        $languages = Language::getActive();
        
        return Inertia::render('Auth/Register', [
            'languages' => $languages,
        ]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => 'required|string|max:50|unique:users',
            'email' => 'required|string|lowercase|email|max:100|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'phone' => 'nullable|string|max:20',
            'language_code' => 'required|exists:languages,code',
        ]);

        // Obtener idioma por defecto si no se especifica
        $languageCode = $request->language_code ?? Language::getDefault()?->code ?? 'es';

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password_hash' => Hash::make($request->password),
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phone' => $request->phone,
            'language_code' => $languageCode,
            'role_id' => 1, // Temporal, se eliminará cuando migremos completamente
            'is_active' => false, // Usuario inactivo hasta confirmar email
        ]);

        // Asignar rol de cliente por defecto (único rol permitido en registro público)
        $clienteRole = Role::where('name', 'cliente')->first();
        if ($clienteRole) {
            $user->assignRole($clienteRole->id, null, 'Registro público como cliente');
        }

        // Enviar evento de registro para confirmación por email
        event(new Registered($user));

        // No hacer login automático, redirigir a página de verificación
        return redirect()->route('verification.notice')->with('status', 'Se ha enviado un correo de confirmación a tu email.');
    }
}
