<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class UserRoleController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:administrador_plataforma']);
    }

    /**
     * Display users and their roles management interface.
     */
    public function index()
    {
        $users = User::with(['roles', 'language'])
                    ->where('id', '!=', Auth::id()) // Excluir al admin actual
                    ->paginate(20);

        $roles = Role::all();

        return Inertia::render('Admin/UserRoles', [
            'users' => $users,
            'roles' => $roles,
        ]);
    }

    /**
     * Assign a role to a user.
     */
    public function assignRole(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'role_id' => 'required|exists:roles,id',
            'notes' => 'nullable|string|max:500',
        ]);

        $user = User::findOrFail($request->user_id);
        $role = Role::findOrFail($request->role_id);

        // Verificar que el usuario no tenga ya este rol
        if ($user->hasRole($role->name)) {
            return back()->withErrors(['role' => 'El usuario ya tiene este rol asignado.']);
        }

        $user->assignRole($role->id, Auth::id(), $request->notes);

        return back()->with('success', "Rol '{$role->name}' asignado exitosamente a {$user->first_name} {$user->last_name}.");
    }

    /**
     * Remove a role from a user.
     */
    public function removeRole(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'role_id' => 'required|exists:roles,id',
        ]);

        $user = User::findOrFail($request->user_id);
        $role = Role::findOrFail($request->role_id);

        // No permitir que se quite el rol de cliente si es el único rol
        if ($role->name === 'cliente' && $user->roles()->count() === 1) {
            return back()->withErrors(['role' => 'No se puede quitar el rol de cliente si es el único rol del usuario.']);
        }

        $user->removeRole($role->id);

        return back()->with('success', "Rol '{$role->name}' removido exitosamente de {$user->first_name} {$user->last_name}.");
    }

    /**
     * Create a new user with administrative roles.
     */
    public function createUser(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50|unique:users',
            'email' => 'required|string|lowercase|email|max:100|unique:users',
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'phone' => 'nullable|string|max:20',
            'language_code' => 'required|exists:languages,code',
            'roles' => 'required|array|min:1',
            'roles.*' => 'exists:roles,id',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Generar contraseña temporal si no se proporciona
        $password = $request->password ?? 'TempPass' . rand(1000, 9999);

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password_hash' => bcrypt($password),
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phone' => $request->phone,
            'language_code' => $request->language_code,
            'is_active' => true, // Los usuarios administrativos se activan inmediatamente
        ]);

        // Asignar roles seleccionados
        foreach ($request->roles as $roleId) {
            $user->assignRole($roleId, Auth::id(), 'Creado por administrador');
        }

        return back()->with('success', "Usuario {$user->first_name} {$user->last_name} creado exitosamente con contraseña: {$password}");
    }

    /**
     * Get user details with roles for editing.
     */
    public function show(User $user)
    {
        $user->load(['roles', 'language']);
        
        return response()->json([
            'user' => $user,
            'role_history' => $user->allRoles()->withPivot(['assigned_at', 'assigned_by', 'notes', 'is_active'])->get(),
        ]);
    }
}
