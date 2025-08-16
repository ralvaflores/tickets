<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'cliente',
                'description' => 'Cliente/Asistente - Compra entradas y asiste a eventos',
                'permissions' => [
                    'tickets.purchase',
                    'tickets.view_own',
                    'tickets.download',
                    'profile.read',
                    'profile.update',
                    'events.view_public'
                ]
            ],
            [
                'name' => 'organizador_evento',
                'description' => 'Organizador del Evento - Crea eventos, define entradas y precios',
                'permissions' => [
                    'events.create',
                    'events.update',
                    'events.delete',
                    'events.manage_own',
                    'tickets.configure',
                    'tickets.view_sales',
                    'promotions.create',
                    'promotions.manage',
                    'reports.sales_own_events',
                    'translations.view',
                    'translations.translate'
                ]
            ],
            [
                'name' => 'vendedor',
                'description' => 'Vendedor/Punto de Venta - Vende entradas físicas y digitales',
                'permissions' => [
                    'tickets.sell',
                    'tickets.view_assigned',
                    'customers.assist',
                    'sales.process',
                    'payments.process',
                    'reports.sales_own'
                ]
            ],
            [
                'name' => 'validador',
                'description' => 'Validador/Staff - Escanea tickets y gestiona accesos',
                'permissions' => [
                    'tickets.scan',
                    'tickets.validate',
                    'access.manage',
                    'incidents.report',
                    'events.access_assigned'
                ]
            ],
            [
                'name' => 'administrador_plataforma',
                'description' => 'Administrador de Plataforma - Configuración completa del sistema',
                'permissions' => [
                    'system.configure',
                    'integrations.manage',
                    'payments.configure',
                    'reports.all',
                    'users.manage',
                    'roles.manage',
                    'technical.support',
                    'platform.admin',
                    'translations.manage',
                    'translations.create',
                    'translations.update',
                    'translations.delete',
                    'translations.approve',
                    'translations.view_all'
                ]
            ],
            [
                'name' => 'marketing',
                'description' => 'Marketing - Promociones y campañas publicitarias',
                'permissions' => [
                    'promotions.create',
                    'promotions.manage',
                    'campaigns.create',
                    'campaigns.manage',
                    'reports.marketing',
                    'analytics.view',
                    'translations.view',
                    'translations.translate'
                ]
            ],
            [
                'name' => 'auditor',
                'description' => 'Auditor/Contable - Supervisión financiera y reconciliación',
                'permissions' => [
                    'finances.audit',
                    'reports.financial',
                    'taxes.manage',
                    'reconciliation.perform',
                    'revenue.track'
                ]
            ],
            [
                'name' => 'soporte_tecnico',
                'description' => 'Soporte Técnico - Asistencia técnica a usuarios',
                'permissions' => [
                    'support.tickets',
                    'users.assist',
                    'technical.troubleshoot',
                    'platform.support',
                    'issues.resolve'
                ]
            ]
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
