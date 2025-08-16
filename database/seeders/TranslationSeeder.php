<?php

namespace Database\Seeders;

use App\Models\Translation;
use App\Models\TranslationText;
use App\Models\Language;
use Illuminate\Database\Seeder;

class TranslationSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Obtener idiomas activos
        $languages = Language::where('is_active', true)->get();
        
        if ($languages->isEmpty()) {
            $this->command->warn('No hay idiomas activos. Ejecuta LanguageSeeder primero.');
            return;
        }

        // Traducciones básicas del sistema
        $translations = [
            // Navegación y menús
            [
                'key' => 'nav.dashboard',
                'category' => 'navigation',
                'description' => 'Enlace del menú principal al dashboard',
                'texts' => [
                    'es' => 'Panel de Control',
                    'en' => 'Dashboard',
                ]
            ],
            [
                'key' => 'nav.events',
                'category' => 'navigation',
                'description' => 'Enlace del menú a eventos',
                'texts' => [
                    'es' => 'Eventos',
                    'en' => 'Events',
                ]
            ],
            [
                'key' => 'nav.tickets',
                'category' => 'navigation',
                'description' => 'Enlace del menú a tickets',
                'texts' => [
                    'es' => 'Entradas',
                    'en' => 'Tickets',
                ]
            ],
            [
                'key' => 'nav.users',
                'category' => 'navigation',
                'description' => 'Enlace del menú a usuarios',
                'texts' => [
                    'es' => 'Usuarios',
                    'en' => 'Users',
                ]
            ],
            [
                'key' => 'nav.translations',
                'category' => 'navigation',
                'description' => 'Enlace del menú a traducciones',
                'texts' => [
                    'es' => 'Traducciones',
                    'en' => 'Translations',
                ]
            ],
            [
                'key' => 'nav.profile',
                'category' => 'navigation',
                'description' => 'Enlace al perfil de usuario',
                'texts' => [
                    'es' => 'Mi Perfil',
                    'en' => 'My Profile',
                ]
            ],
            [
                'key' => 'nav.logout',
                'category' => 'navigation',
                'description' => 'Enlace para cerrar sesión',
                'texts' => [
                    'es' => 'Cerrar Sesión',
                    'en' => 'Logout',
                ]
            ],

            // Autenticación
            [
                'key' => 'auth.login',
                'category' => 'authentication',
                'description' => 'Título de la página de login',
                'texts' => [
                    'es' => 'Iniciar Sesión',
                    'en' => 'Login',
                ]
            ],
            [
                'key' => 'auth.register',
                'category' => 'authentication',
                'description' => 'Título de la página de registro',
                'texts' => [
                    'es' => 'Registrarse',
                    'en' => 'Register',
                ]
            ],
            [
                'key' => 'auth.email',
                'category' => 'authentication',
                'description' => 'Etiqueta del campo email',
                'texts' => [
                    'es' => 'Correo Electrónico',
                    'en' => 'Email',
                ]
            ],
            [
                'key' => 'auth.password',
                'category' => 'authentication',
                'description' => 'Etiqueta del campo contraseña',
                'texts' => [
                    'es' => 'Contraseña',
                    'en' => 'Password',
                ]
            ],
            [
                'key' => 'auth.remember_me',
                'category' => 'authentication',
                'description' => 'Texto para recordar sesión',
                'texts' => [
                    'es' => 'Recordarme',
                    'en' => 'Remember me',
                ]
            ],

            // Acciones comunes
            [
                'key' => 'actions.create',
                'category' => 'actions',
                'description' => 'Botón para crear nuevo elemento',
                'texts' => [
                    'es' => 'Crear',
                    'en' => 'Create',
                ]
            ],
            [
                'key' => 'actions.edit',
                'category' => 'actions',
                'description' => 'Botón para editar elemento',
                'texts' => [
                    'es' => 'Editar',
                    'en' => 'Edit',
                ]
            ],
            [
                'key' => 'actions.delete',
                'category' => 'actions',
                'description' => 'Botón para eliminar elemento',
                'texts' => [
                    'es' => 'Eliminar',
                    'en' => 'Delete',
                ]
            ],
            [
                'key' => 'actions.save',
                'category' => 'actions',
                'description' => 'Botón para guardar cambios',
                'texts' => [
                    'es' => 'Guardar',
                    'en' => 'Save',
                ]
            ],
            [
                'key' => 'actions.cancel',
                'category' => 'actions',
                'description' => 'Botón para cancelar acción',
                'texts' => [
                    'es' => 'Cancelar',
                    'en' => 'Cancel',
                ]
            ],
            [
                'key' => 'actions.view',
                'category' => 'actions',
                'description' => 'Botón para ver detalles',
                'texts' => [
                    'es' => 'Ver',
                    'en' => 'View',
                ]
            ],
            [
                'key' => 'actions.approve',
                'category' => 'actions',
                'description' => 'Botón para aprobar elemento',
                'texts' => [
                    'es' => 'Aprobar',
                    'en' => 'Approve',
                ]
            ],
            [
                'key' => 'actions.reject',
                'category' => 'actions',
                'description' => 'Botón para rechazar elemento',
                'texts' => [
                    'es' => 'Rechazar',
                    'en' => 'Reject',
                ]
            ],

            // Mensajes del sistema
            [
                'key' => 'messages.success',
                'category' => 'messages',
                'description' => 'Mensaje genérico de éxito',
                'texts' => [
                    'es' => 'Operación realizada exitosamente',
                    'en' => 'Operation completed successfully',
                ]
            ],
            [
                'key' => 'messages.error',
                'category' => 'messages',
                'description' => 'Mensaje genérico de error',
                'texts' => [
                    'es' => 'Ha ocurrido un error',
                    'en' => 'An error has occurred',
                ]
            ],
            [
                'key' => 'messages.confirm_delete',
                'category' => 'messages',
                'description' => 'Mensaje de confirmación para eliminar',
                'texts' => [
                    'es' => '¿Estás seguro de que deseas eliminar este elemento?',
                    'en' => 'Are you sure you want to delete this item?',
                ]
            ],
            [
                'key' => 'messages.no_data',
                'category' => 'messages',
                'description' => 'Mensaje cuando no hay datos',
                'texts' => [
                    'es' => 'No hay datos disponibles',
                    'en' => 'No data available',
                ]
            ],

            // Gestión de traducciones
            [
                'key' => 'translations.title',
                'category' => 'translations',
                'description' => 'Título de la página de traducciones',
                'texts' => [
                    'es' => 'Gestión de Traducciones',
                    'en' => 'Translation Management',
                ]
            ],
            [
                'key' => 'translations.key',
                'category' => 'translations',
                'description' => 'Etiqueta para clave de traducción',
                'texts' => [
                    'es' => 'Clave',
                    'en' => 'Key',
                ]
            ],
            [
                'key' => 'translations.category',
                'category' => 'translations',
                'description' => 'Etiqueta para categoría de traducción',
                'texts' => [
                    'es' => 'Categoría',
                    'en' => 'Category',
                ]
            ],
            [
                'key' => 'translations.description',
                'category' => 'translations',
                'description' => 'Etiqueta para descripción de traducción',
                'texts' => [
                    'es' => 'Descripción',
                    'en' => 'Description',
                ]
            ],
            [
                'key' => 'translations.status',
                'category' => 'translations',
                'description' => 'Etiqueta para estado de traducción',
                'texts' => [
                    'es' => 'Estado',
                    'en' => 'Status',
                ]
            ],
            [
                'key' => 'translations.pending',
                'category' => 'translations',
                'description' => 'Estado pendiente de aprobación',
                'texts' => [
                    'es' => 'Pendiente',
                    'en' => 'Pending',
                ]
            ],
            [
                'key' => 'translations.approved',
                'category' => 'translations',
                'description' => 'Estado aprobado',
                'texts' => [
                    'es' => 'Aprobado',
                    'en' => 'Approved',
                ]
            ],
        ];

        $this->command->info('Creando traducciones básicas del sistema...');

        foreach ($translations as $translationData) {
            // Crear o actualizar la traducción
            $translation = Translation::updateOrCreate(
                ['translation_key' => $translationData['key']],
                [
                    'category' => $translationData['category'],
                    'description' => $translationData['description'],
                    'is_active' => true,
                ]
            );

            // Crear textos para cada idioma
            foreach ($translationData['texts'] as $langCode => $text) {
                if ($languages->where('code', $langCode)->isNotEmpty()) {
                    TranslationText::updateOrCreate(
                        [
                            'translation_id' => $translation->translation_id,
                            'language_code' => $langCode,
                        ],
                        [
                            'translated_text' => $text,
                            'is_approved' => true, // Auto-aprobar traducciones del seeder
                            'approved_at' => now(),
                        ]
                    );
                }
            }

            $this->command->line("✓ Traducción creada: {$translationData['key']}");
        }

        $this->command->info('✅ Traducciones básicas creadas exitosamente.');
    }
}
