import React from 'react';
import { Head, Link, router } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import { 
    ArrowLeftIcon, 
    LanguageIcon,
    PencilIcon,
    TrashIcon,
    CheckCircleIcon,
    XCircleIcon,
    StarIcon,
    UserGroupIcon,
    ChatBubbleLeftRightIcon
} from '@heroicons/react/24/outline';

export default function Show({ auth, language, stats }) {
    const toggleStatus = () => {
        router.post(route('admin.languages.toggle-status', language.code), {}, {
            preserveScroll: true,
        });
    };

    const setAsDefault = () => {
        if (confirm(`¿Estás seguro de que deseas establecer ${language.name} como idioma predeterminado?`)) {
            router.post(route('admin.languages.set-default', language.code), {}, {
                preserveScroll: true,
            });
        }
    };

    const deleteLanguage = () => {
        if (confirm(`¿Estás seguro de que deseas eliminar el idioma ${language.name}? Esta acción no se puede deshacer.`)) {
            router.delete(route('admin.languages.destroy', language.code));
        }
    };

    const getStatusBadge = () => {
        if (language.is_default) {
            return (
                <span className="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                    <StarIcon className="w-4 h-4 mr-1" />
                    Predeterminado
                </span>
            );
        } else if (language.is_active) {
            return (
                <span className="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                    <CheckCircleIcon className="w-4 h-4 mr-1" />
                    Activo
                </span>
            );
        } else {
            return (
                <span className="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                    <XCircleIcon className="w-4 h-4 mr-1" />
                    Inactivo
                </span>
            );
        }
    };

    return (
        <AdminLayout
            title={`Idioma: ${language.name}`}
            header={<h2 className="font-semibold text-xl text-gray-800 leading-tight">Detalles del Idioma</h2>}
        >
            <Head title={`Idioma: ${language.name}`} />

            <div className="py-12">
                <div className="max-w-4xl mx-auto sm:px-6 lg:px-8">
                    {/* Encabezado */}
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                        <div className="p-6">
                            <div className="flex items-center justify-between">
                                <div className="flex items-center">
                                    <Link
                                        href={route('admin.languages.index')}
                                        className="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 mr-4"
                                    >
                                        <ArrowLeftIcon className="h-4 w-4 mr-2" />
                                        Volver
                                    </Link>
                                    <div className="flex items-center">
                                        <div className="flex-shrink-0 h-12 w-12">
                                            <div className="h-12 w-12 rounded-full bg-gray-100 flex items-center justify-center text-xl">
                                                {language.flag_emoji || <LanguageIcon className="h-8 w-8 text-gray-600" />}
                                            </div>
                                        </div>
                                        <div className="ml-4">
                                            <h1 className="text-2xl font-bold text-gray-900">{language.name}</h1>
                                            <p className="text-lg text-gray-600">{language.native_name}</p>
                                        </div>
                                        <div className="ml-4">
                                            {getStatusBadge()}
                                        </div>
                                    </div>
                                </div>
                                <div className="flex space-x-2">
                                    <Link
                                        href={route('admin.languages.edit', language.code)}
                                        className="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                    >
                                        <PencilIcon className="h-4 w-4 mr-2" />
                                        Editar
                                    </Link>
                                    {!language.is_default && (
                                        <>
                                            <button
                                                onClick={toggleStatus}
                                                className={`inline-flex items-center px-3 py-2 border border-transparent shadow-sm text-sm leading-4 font-medium rounded-md text-white focus:outline-none focus:ring-2 focus:ring-offset-2 ${
                                                    language.is_active 
                                                        ? 'bg-red-600 hover:bg-red-700 focus:ring-red-500' 
                                                        : 'bg-green-600 hover:bg-green-700 focus:ring-green-500'
                                                }`}
                                            >
                                                {language.is_active ? (
                                                    <>
                                                        <XCircleIcon className="h-4 w-4 mr-2" />
                                                        Desactivar
                                                    </>
                                                ) : (
                                                    <>
                                                        <CheckCircleIcon className="h-4 w-4 mr-2" />
                                                        Activar
                                                    </>
                                                )}
                                            </button>
                                            {language.is_active && (
                                                <button
                                                    onClick={setAsDefault}
                                                    className="inline-flex items-center px-3 py-2 border border-transparent shadow-sm text-sm leading-4 font-medium rounded-md text-white bg-yellow-600 hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500"
                                                >
                                                    <StarIcon className="h-4 w-4 mr-2" />
                                                    Predeterminado
                                                </button>
                                            )}
                                            <button
                                                onClick={deleteLanguage}
                                                className="inline-flex items-center px-3 py-2 border border-transparent shadow-sm text-sm leading-4 font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                                            >
                                                <TrashIcon className="h-4 w-4 mr-2" />
                                                Eliminar
                                            </button>
                                        </>
                                    )}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        {/* Información básica */}
                        <div className="lg:col-span-2">
                            <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div className="p-6">
                                    <h3 className="text-lg font-medium text-gray-900 mb-4">Información Básica</h3>
                                    <dl className="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                                        <div>
                                            <dt className="text-sm font-medium text-gray-500">Código</dt>
                                            <dd className="mt-1 text-sm text-gray-900">
                                                <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 font-mono">
                                                    {language.code.toUpperCase()}
                                                </span>
                                            </dd>
                                        </div>
                                        <div>
                                            <dt className="text-sm font-medium text-gray-500">Nombre</dt>
                                            <dd className="mt-1 text-sm text-gray-900">{language.name}</dd>
                                        </div>
                                        <div>
                                            <dt className="text-sm font-medium text-gray-500">Nombre Nativo</dt>
                                            <dd className="mt-1 text-sm text-gray-900">{language.native_name}</dd>
                                        </div>
                                        <div>
                                            <dt className="text-sm font-medium text-gray-500">Bandera</dt>
                                            <dd className="mt-1 text-sm text-gray-900">
                                                {language.flag_emoji ? (
                                                    <span className="text-2xl">{language.flag_emoji}</span>
                                                ) : (
                                                    <span className="text-gray-400">No definida</span>
                                                )}
                                            </dd>
                                        </div>
                                        <div>
                                            <dt className="text-sm font-medium text-gray-500">Estado</dt>
                                            <dd className="mt-1 text-sm text-gray-900">
                                                {getStatusBadge()}
                                            </dd>
                                        </div>
                                        <div>
                                            <dt className="text-sm font-medium text-gray-500">Fecha de Creación</dt>
                                            <dd className="mt-1 text-sm text-gray-900">
                                                {new Date(language.created_at).toLocaleDateString('es-ES', {
                                                    year: 'numeric',
                                                    month: 'long',
                                                    day: 'numeric',
                                                    hour: '2-digit',
                                                    minute: '2-digit'
                                                })}
                                            </dd>
                                        </div>
                                    </dl>
                                </div>
                            </div>
                        </div>

                        {/* Estadísticas */}
                        <div className="space-y-6">
                            <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div className="p-6">
                                    <h3 className="text-lg font-medium text-gray-900 mb-4">Estadísticas de Uso</h3>
                                    <div className="space-y-4">
                                        <div className="flex items-center justify-between">
                                            <div className="flex items-center">
                                                <UserGroupIcon className="h-5 w-5 text-blue-500 mr-2" />
                                                <span className="text-sm text-gray-600">Usuarios</span>
                                            </div>
                                            <span className="text-lg font-semibold text-gray-900">{stats.users_count}</span>
                                        </div>
                                        <div className="flex items-center justify-between">
                                            <div className="flex items-center">
                                                <ChatBubbleLeftRightIcon className="h-5 w-5 text-green-500 mr-2" />
                                                <span className="text-sm text-gray-600">Traducciones</span>
                                            </div>
                                            <span className="text-lg font-semibold text-gray-900">{stats.translations_count}</span>
                                        </div>
                                        <div className="flex items-center justify-between">
                                            <div className="flex items-center">
                                                <CheckCircleIcon className="h-5 w-5 text-green-500 mr-2" />
                                                <span className="text-sm text-gray-600">Aprobadas</span>
                                            </div>
                                            <span className="text-lg font-semibold text-green-600">{stats.approved_translations}</span>
                                        </div>
                                        <div className="flex items-center justify-between">
                                            <div className="flex items-center">
                                                <XCircleIcon className="h-5 w-5 text-yellow-500 mr-2" />
                                                <span className="text-sm text-gray-600">Pendientes</span>
                                            </div>
                                            <span className="text-lg font-semibold text-yellow-600">{stats.pending_translations}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {/* Acciones rápidas */}
                            <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div className="p-6">
                                    <h3 className="text-lg font-medium text-gray-900 mb-4">Acciones Rápidas</h3>
                                    <div className="space-y-3">
                                        <Link
                                            href={route('admin.translations.index', { language: language.code })}
                                            className="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                        >
                                            <ChatBubbleLeftRightIcon className="h-4 w-4 mr-2" />
                                            Ver Traducciones
                                        </Link>
                                        <Link
                                            href={route('admin.users.index', { language: language.code })}
                                            className="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                        >
                                            <UserGroupIcon className="h-4 w-4 mr-2" />
                                            Ver Usuarios
                                        </Link>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {/* Información adicional */}
                    {language.is_default && (
                        <div className="mt-6">
                            <div className="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                                <div className="flex">
                                    <div className="flex-shrink-0">
                                        <StarIcon className="h-5 w-5 text-yellow-400" />
                                    </div>
                                    <div className="ml-3">
                                        <h3 className="text-sm font-medium text-yellow-800">
                                            Idioma Predeterminado
                                        </h3>
                                        <div className="mt-2 text-sm text-yellow-700">
                                            <p>
                                                Este es el idioma predeterminado del sistema. Se utiliza cuando no se especifica 
                                                otro idioma o cuando un usuario no ha seleccionado su preferencia de idioma.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    )}
                </div>
            </div>
        </AdminLayout>
    );
}
