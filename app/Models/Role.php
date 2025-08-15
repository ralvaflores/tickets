<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'permissions',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'permissions' => 'array',
        ];
    }

    /**
     * Get the users assigned to this role (many-to-many).
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_role')
                    ->withPivot(['assigned_at', 'assigned_by', 'notes', 'is_active'])
                    ->withTimestamps()
                    ->wherePivot('is_active', true);
    }

    /**
     * Get all users (including inactive assignments) for this role.
     */
    public function allUsers()
    {
        return $this->belongsToMany(User::class, 'user_role')
                    ->withPivot(['assigned_at', 'assigned_by', 'notes', 'is_active'])
                    ->withTimestamps();
    }

    /**
     * Check if role has a specific permission.
     */
    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->permissions ?? []);
    }
}
