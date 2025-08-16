<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\EmailConfirmationNotification;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'email',
        'password_hash',
        'first_name',
        'last_name',
        'phone',
        'language_code',
        'role_id',
        'is_active',
        'last_login_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password_hash' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    /**
     * Get the roles assigned to the user (many-to-many).
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_role')
                    ->withPivot(['assigned_at', 'assigned_by', 'notes', 'is_active'])
                    ->withTimestamps()
                    ->wherePivot('is_active', true);
    }

    /**
     * Get all roles (including inactive) for the user.
     */
    public function allRoles()
    {
        return $this->belongsToMany(Role::class, 'user_role')
                    ->withPivot(['assigned_at', 'assigned_by', 'notes', 'is_active'])
                    ->withTimestamps();
    }

    /**
     * Get the primary role (for backward compatibility).
     */
    public function role()
    {
        return $this->roles()->first();
    }

    /**
     * Get the language that owns the user.
     */
    public function language()
    {
        return $this->belongsTo(Language::class, 'language_code', 'code');
    }

    /**
     * Override the password attribute accessor for compatibility.
     */
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    /**
     * Check if user has a specific permission across all roles.
     */
    public function hasPermission(string $permission): bool
    {
        return $this->roles->some(function ($role) use ($permission) {
            return $role->hasPermission($permission);
        });
    }

    /**
     * Check if user has a specific role.
     */
    public function hasRole(string $roleName): bool
    {
        return $this->roles->contains('name', $roleName);
    }

    /**
     * Check if user has any of the specified roles.
     */
    public function hasAnyRole(array $roleNames): bool
    {
        return $this->roles->whereIn('name', $roleNames)->isNotEmpty();
    }

    /**
     * Assign a role to the user.
     */
    public function assignRole($role, $assignedBy = null, $notes = null)
    {
        $roleId = is_string($role) ? Role::where('name', $role)->first()?->id : $role;
        
        if (!$roleId) {
            throw new \InvalidArgumentException('Role not found');
        }

        return $this->roles()->attach($roleId, [
            'assigned_at' => now(),
            'assigned_by' => $assignedBy,
            'notes' => $notes,
            'is_active' => true,
        ]);
    }

    /**
     * Remove a role from the user.
     */
    public function removeRole($role)
    {
        $roleId = is_string($role) ? Role::where('name', $role)->first()?->id : $role;
        
        if (!$roleId) {
            throw new \InvalidArgumentException('Role not found');
        }

        return $this->roles()->detach($roleId);
    }

    /**
     * Check if user is a client/customer (can register publicly).
     */
    public function isClient(): bool
    {
        return $this->hasRole('cliente');
    }

    /**
     * Check if user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->hasRole('administrador_plataforma');
    }

    /**
     * Check if user has any of the given permissions.
     */
    public function hasAnyPermission(array $permissions): bool
    {
        return collect($permissions)->some(function ($permission) {
            return $this->hasPermission($permission);
        });
    }

    /**
     * Check if user has all of the given permissions.
     */
    public function hasAllPermissions(array $permissions): bool
    {
        return collect($permissions)->every(function ($permission) {
            return $this->hasPermission($permission);
        });
    }

    /**
     * Get all permissions for this user from their roles.
     */
    public function getAllPermissions(): array
    {
        return $this->roles->flatMap(function ($role) {
            return $role->permissions ?? [];
        })->unique()->values()->toArray();
    }

    /**
     * Send the email verification notification.
     */
    public function sendEmailVerificationNotification()
    {
        $this->notify(new EmailConfirmationNotification);
    }
}
