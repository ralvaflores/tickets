<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Language;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Verificar que el rol administrador existe
        $adminRole = Role::find(5); // ID 5 según especificación
        if (!$adminRole) {
            $this->command->error('El rol con ID 5 no existe. Verifica que los roles estén creados correctamente.');
            return;
        }

        // Verificar que el idioma español existe
        $spanishLanguage = Language::where('code', 'es')->first();
        if (!$spanishLanguage) {
            $this->command->error('El idioma español (es) no existe. Verifica que los idiomas estén creados correctamente.');
            return;
        }

        // Verificar si el usuario ya existe
        $existingUser = User::where('email', 'roosbelth@admin.com')->first();
        if ($existingUser) {
            $this->command->info('El usuario administrador roosbelth ya existe.');
            return;
        }

        // Crear el usuario administrador
        $adminUser = User::create([
            'username' => 'roosbelth_admin',
            'email' => 'roosbelth@admin.com',
            'password_hash' => Hash::make('Admin123!'), // Contraseña segura por defecto
            'first_name' => 'Roosbelth',
            'last_name' => 'Alva Flores',
            'phone' => null,
            'language_code' => 'es',
            'role_id' => 5, // Temporal para compatibilidad
            'is_active' => true,
            'email_verified_at' => now(), // Pre-verificado
        ]);

        // Asignar el rol de administrador usando el sistema muchos-a-muchos
        $adminUser->assignRole(5, null, 'Usuario administrador principal creado por seeder');

        $this->command->info('✅ Usuario administrador creado exitosamente:');
        $this->command->info("   Nombre: {$adminUser->first_name} {$adminUser->last_name}");
        $this->command->info("   Username: {$adminUser->username}");
        $this->command->info("   Email: {$adminUser->email}");
        $this->command->info("   Contraseña: Admin123!");
        $this->command->info("   Rol: {$adminRole->name}");
        $this->command->info("   Idioma: Español");
    }
}
