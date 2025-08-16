<?php

namespace App\Http\Controllers\Admin;

//use App\Http\Controllers\Controller;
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
        //$this->middleware(['auth', 'role:administrador_plataforma']);
        $this->middleware(['auth', 'role:administrador_plataforma']);
    }

    /**
     * Display users and their roles management interface.
     */
    public function index(Request $request)
    {
        $query = User::with(['roles', 'language'])
                    ->where('id', '!=', Auth::id()); // Excluir al admin actual

        // Filtros
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->whereHas('roles', function ($q) use ($request) {
                $q->where('name', $request->role);
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(20);
        $roles = Role::all();

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
            'roles' => $roles,
            'filters' => $request->only(['search', 'role']),
        ]);
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        $roles = Role::all();
        $languages = \App\Models\Language::where('is_active', true)->get();

        return Inertia::render('Admin/Users/Create', [
            'roles' => $roles,
            'languages' => $languages,
        ]);
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50|unique:users',
            'email' => 'required|string|lowercase|email|max:100|unique:users',
            'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()],
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'phone' => 'nullable|string|max:20',
            'language_code' => 'required|exists:languages,code',
            'roles' => 'required|array|min:1',
            'roles.*' => 'exists:roles,id',
            'is_active' => 'boolean',
        ]);

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password_hash' => \Illuminate\Support\Facades\Hash::make($request->password),
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phone' => $request->phone,
            'language_code' => $request->language_code,
            'is_active' => $request->is_active ?? true,
            'email_verified_at' => now(), // Admin-created users are auto-verified
        ]);

        // Asignar roles
        foreach ($request->roles as $roleId) {
            $user->assignRole($roleId, Auth::id(), 'Usuario creado por administrador');
        }

        return redirect()->route('admin.users.index')
                       ->with('success', 'Usuario creado exitosamente.');
    }

    /**
     * Display the specified user.
     */
    /* public function show(User $user)
    {
        $user->load(['roles', 'language']);
        
        return Inertia::render('Admin/Users/Show', [
            'user' => $user,
        ]);
    } */

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        $user->load(['roles']);
        $roles = Role::all();
        $languages = \App\Models\Language::where('is_active', true)->get();

        return Inertia::render('Admin/Users/Edit', [
            'user' => $user,
            'roles' => $roles,
            'languages' => $languages,
        ]);
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'username' => 'required|string|max:50|unique:users,username,' . $user->id,
            'email' => 'required|string|lowercase|email|max:100|unique:users,email,' . $user->id,
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'phone' => 'nullable|string|max:20',
            'language_code' => 'required|exists:languages,code',
            'is_active' => 'boolean',
        ]);

        $user->update([
            'username' => $request->username,
            'email' => $request->email,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phone' => $request->phone,
            'language_code' => $request->language_code,
            'is_active' => $request->is_active ?? true,
        ]);

        return redirect()->route('admin.users.show', $user)
                       ->with('success', 'Usuario actualizado exitosamente.');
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
