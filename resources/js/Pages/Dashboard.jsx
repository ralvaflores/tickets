import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, usePage } from '@inertiajs/react';
import { 
    UsersIcon, 
    LanguageIcon, 
    GlobeAltIcon,
    UserGroupIcon,
    Cog6ToothIcon,
    ChartBarIcon,
    ShieldCheckIcon,
    SparklesIcon
} from '@heroicons/react/24/outline';

export default function Dashboard() {
    const { auth } = usePage().props;
    const user = auth.user;
    
    // Verificar si el usuario es administrador
    const isAdmin = user.roles?.some(role => role.name === 'administrador_plataforma') || false;

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800">
                    Dashboard
                </h2>
            }
        >
            <Head title="Dashboard" />

            <div className="py-6">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    {/* Banner Administrativo - Solo para Administradores */}
                    {isAdmin && (
                        <div className="mb-6">
                            <div className="relative overflow-hidden rounded-xl bg-gradient-to-r from-indigo-600 via-purple-600 to-blue-600 shadow-xl">
                                {/* Patrón de fondo decorativo */}
                                <div className="absolute inset-0 bg-black/10"></div>
                                <div className="absolute -top-4 -right-4 h-32 w-32 rounded-full bg-white/10"></div>
                                <div className="absolute -bottom-4 -left-4 h-24 w-24 rounded-full bg-white/10"></div>
                                
                                <div className="relative px-6 py-8 sm:px-8">
                                    <div className="flex items-center justify-between">
                                        <div className="flex items-center space-x-4">
                                            <div className="flex h-12 w-12 items-center justify-center rounded-full bg-white/20 backdrop-blur-sm">
                                                <ShieldCheckIcon className="h-6 w-6 text-white" />
                                            </div>
                                            <div>
                                                <h3 className="text-xl font-bold text-white">
                                                    Panel de Administración
                                                </h3>
                                                <p className="text-indigo-100">
                                                    Bienvenido, {user.first_name}. Gestiona tu plataforma desde aquí.
                                                </p>
                                            </div>
                                        </div>
                                        
                                        {/* Botones de Acción */}
                                        <div className="flex space-x-3">
                                            <Link
                                                href={route('admin.users.index')}
                                                className="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150"
                                            >
                                                <UserGroupIcon className="w-4 h-4 mr-2" />
                                                Gestionar Usuarios
                                            </Link>
                                            <Link
                                                href={route('admin.languages.index')}
                                                className="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150"
                                            >
                                                <GlobeAltIcon className="w-4 h-4 mr-2" />
                                                Gestionar Idiomas
                                            </Link>
                                            <Link
                                                href={route('admin.translations.index')}
                                                className="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150"
                                            >
                                                <LanguageIcon className="w-4 h-4 mr-2" />
                                                Gestionar Traducciones
                                            </Link>
                                        </div>
                                    </div>
                                    
                                    {/* Estadísticas rápidas */}
                                    <div className="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
                                        <div className="rounded-lg bg-white/10 p-4 backdrop-blur-sm">
                                            <div className="flex items-center">
                                                <UsersIcon className="h-8 w-8 text-white/80" />
                                                <div className="ml-3">
                                                    <p className="text-sm text-indigo-100">Usuarios Activos</p>
                                                    <p className="text-lg font-semibold text-white">
                                                        {user.total_users || '---'}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div className="rounded-lg bg-white/10 p-4 backdrop-blur-sm">
                                            <div className="flex items-center">
                                                <LanguageIcon className="h-8 w-8 text-white/80" />
                                                <div className="ml-3">
                                                    <p className="text-sm text-indigo-100">Traducciones</p>
                                                    <p className="text-lg font-semibold text-white">
                                                        {user.total_translations || '31+'}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div className="rounded-lg bg-white/10 p-4 backdrop-blur-sm">
                                            <div className="flex items-center">
                                                <SparklesIcon className="h-8 w-8 text-white/80" />
                                                <div className="ml-3">
                                                    <p className="text-sm text-indigo-100">Sistema</p>
                                                    <p className="text-lg font-semibold text-white">Activo</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* Contenido Principal del Dashboard */}
                    <div className="grid grid-cols-1 gap-6 lg:grid-cols-2">
                        {/* Tarjeta de Bienvenida */}
                        <div className="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                            <div className="p-6">
                                <div className="flex items-center">
                                    <div className="flex h-12 w-12 items-center justify-center rounded-full bg-green-100">
                                        <ChartBarIcon className="h-6 w-6 text-green-600" />
                                    </div>
                                    <div className="ml-4">
                                        <h3 className="text-lg font-medium text-gray-900">
                                            ¡Bienvenido de vuelta!
                                        </h3>
                                        <p className="text-sm text-gray-500">
                                            Hola {user.first_name}, has iniciado sesión exitosamente.
                                        </p>
                                    </div>
                                </div>
                                
                                <div className="mt-6">
                                    <div className="text-sm text-gray-600">
                                        <p><strong>Usuario:</strong> {user.username}</p>
                                        <p><strong>Email:</strong> {user.email}</p>
                                        <p><strong>Roles:</strong> {user.roles?.map(role => role.name).join(', ') || 'Cliente'}</p>
                                        <p><strong>Idioma:</strong> {user.language_code?.toUpperCase() || 'ES'}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* Acciones Rápidas */}
                        <div className="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                            <div className="p-6">
                                <h3 className="text-lg font-medium text-gray-900 mb-4">
                                    Acciones Rápidas
                                </h3>
                                <div className="space-y-3">
                                    <Link
                                        href={route('profile.edit')}
                                        className="flex items-center rounded-lg border border-gray-200 p-3 hover:bg-gray-50 transition-colors"
                                    >
                                        <Cog6ToothIcon className="h-5 w-5 text-gray-400 mr-3" />
                                        <div>
                                            <p className="text-sm font-medium text-gray-900">Editar Perfil</p>
                                            <p className="text-xs text-gray-500">Actualiza tu información personal</p>
                                        </div>
                                    </Link>
                                    
                                    {isAdmin && (
                                        <>
                                            <Link
                                                href={route('admin.users.index')}
                                                className="flex items-center rounded-lg border border-gray-200 p-3 hover:bg-gray-50 transition-colors"
                                            >
                                                <UsersIcon className="h-5 w-5 text-gray-400 mr-3" />
                                                <div>
                                                    <p className="text-sm font-medium text-gray-900">Gestionar Usuarios</p>
                                                    <p className="text-xs text-gray-500">Administrar usuarios y roles</p>
                                                </div>
                                            </Link>
                                            
                                            <Link
                                                href={route('admin.translations.index')}
                                                className="flex items-center rounded-lg border border-gray-200 p-3 hover:bg-gray-50 transition-colors"
                                            >
                                                <LanguageIcon className="h-5 w-5 text-gray-400 mr-3" />
                                                <div>
                                                    <p className="text-sm font-medium text-gray-900">Gestionar Traducciones</p>
                                                    <p className="text-xs text-gray-500">Sistema multiidioma</p>
                                                </div>
                                            </Link>
                                        </>
                                    )}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
