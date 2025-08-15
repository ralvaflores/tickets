<?php

namespace Database\Seeders;

use App\Models\Language;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $languages = [
            ['code' => 'es', 'name' => 'Español', 'native_name' => 'Español', 'is_active' => true, 'is_default' => true],
            ['code' => 'en', 'name' => 'English', 'native_name' => 'English', 'is_active' => true, 'is_default' => false],
            ['code' => 'fr', 'name' => 'Français', 'native_name' => 'Français', 'is_active' => true, 'is_default' => false],
            ['code' => 'pt', 'name' => 'Português', 'native_name' => 'Português', 'is_active' => true, 'is_default' => false],
        ];

        foreach ($languages as $language) {
            Language::create($language);
        }
    }
}
