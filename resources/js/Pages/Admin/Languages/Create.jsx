import React, { useState } from 'react';
import { Head, Link, useForm } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import { ArrowLeftIcon, LanguageIcon } from '@heroicons/react/24/outline';

export default function Create({ auth }) {
    const { data, setData, post, processing, errors } = useForm({
        code: '',
        name: '',
        native_name: '',
        flag_emoji: '',
        is_active: true,
        is_default: false,
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post(route('admin.languages.store'));
    };

    return (
        <AdminLayout
            title="Crear Idioma"
            header={<h2 className="font-semibold text-xl text-gray-800 leading-tight">Crear Nuevo Idioma</h2>}
        >
            <Head title="Crear Idioma" />

            <div className="py-12">
                <div className="max-w-3xl mx-auto sm:px-6 lg:px-8">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div className="p-6">
                            <div className="flex items-center justify-between mb-6">
                                <div className="flex items-center">
                                    <LanguageIcon className="h-8 w-8 text-indigo-600 mr-3" />
                                    <h3 className="text-lg font-medium text-gray-900">Información del Idioma</h3>
                                </div>
                                <Link
                                    href={route('admin.languages.index')}
                                    className="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                >
                                    <ArrowLeftIcon className="h-4 w-4 mr-2" />
                                    Volver
                                </Link>
                            </div>

                            <form onSubmit={handleSubmit} className="space-y-6">
                                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    {/* Código del idioma */}
                                    <div>
                                        <label htmlFor="code" className="block text-sm font-medium text-gray-700">
                                            Código del Idioma *
                                        </label>
                                        <input
                                            type="text"
                                            id="code"
                                            value={data.code}
                                            onChange={(e) => setData('code', e.target.value.toLowerCase())}
                                            className={`mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm ${
                                                errors.code ? 'border-red-300' : ''
                                            }`}
                                            placeholder="es, en, fr, etc."
                                            maxLength="2"
                                            required
                                        />
                                        {errors.code && (
                                            <p className="mt-1 text-sm text-red-600">{errors.code}</p>
                                        )}
                                        <p className="mt-1 text-xs text-gray-500">
                                            Código ISO 639-1 de 2 letras (ej: es, en, fr)
                                        </p>
                                    </div>

                                    {/* Nombre del idioma */}
                                    <div>
                                        <label htmlFor="name" className="block text-sm font-medium text-gray-700">
                                            Nombre del Idioma *
                                        </label>
                                        <input
                                            type="text"
                                            id="name"
                                            value={data.name}
                                            onChange={(e) => setData('name', e.target.value)}
                                            className={`mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm ${
                                                errors.name ? 'border-red-300' : ''
                                            }`}
                                            placeholder="Español, English, Français, etc."
                                            required
                                        />
                                        {errors.name && (
                                            <p className="mt-1 text-sm text-red-600">{errors.name}</p>
                                        )}
                                        <p className="mt-1 text-xs text-gray-500">
                                            Nombre del idioma en español
                                        </p>
                                    </div>
                                </div>

                                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    {/* Nombre nativo */}
                                    <div>
                                        <label htmlFor="native_name" className="block text-sm font-medium text-gray-700">
                                            Nombre Nativo *
                                        </label>
                                        <input
                                            type="text"
                                            id="native_name"
                                            value={data.native_name}
                                            onChange={(e) => setData('native_name', e.target.value)}
                                            className={`mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm ${
                                                errors.native_name ? 'border-red-300' : ''
                                            }`}
                                            placeholder="Español, English, Français, etc."
                                            required
                                        />
                                        {errors.native_name && (
                                            <p className="mt-1 text-sm text-red-600">{errors.native_name}</p>
                                        )}
                                        <p className="mt-1 text-xs text-gray-500">
                                            Nombre del idioma en su idioma nativo
                                        </p>
                                    </div>

                                    {/* Emoji de bandera */}
                                    <div>
                                        <label htmlFor="flag_emoji" className="block text-sm font-medium text-gray-700">
                                            Emoji de Bandera
                                        </label>
                                        <input
                                            type="text"
                                            id="flag_emoji"
                                            value={data.flag_emoji}
                                            onChange={(e) => setData('flag_emoji', e.target.value)}
                                            className={`mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm ${
                                                errors.flag_emoji ? 'border-red-300' : ''
                                            }`}
                                            placeholder="🇪🇸, 🇺🇸, 🇫🇷, etc."
                                            maxLength="10"
                                        />
                                        {errors.flag_emoji && (
                                            <p className="mt-1 text-sm text-red-600">{errors.flag_emoji}</p>
                                        )}
                                        <p className="mt-1 text-xs text-gray-500">
                                            Emoji de la bandera del país (opcional)
                                        </p>
                                    </div>
                                </div>

                                {/* Configuración */}
                                <div className="space-y-4">
                                    <h4 className="text-md font-medium text-gray-900">Configuración</h4>
                                    
                                    <div className="flex items-center">
                                        <input
                                            id="is_active"
                                            type="checkbox"
                                            checked={data.is_active}
                                            onChange={(e) => setData('is_active', e.target.checked)}
                                            className="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                                        />
                                        <label htmlFor="is_active" className="ml-2 block text-sm text-gray-900">
                                            Idioma activo
                                        </label>
                                    </div>
                                    <p className="text-xs text-gray-500 ml-6">
                                        Los idiomas activos están disponibles para los usuarios
                                    </p>

                                    <div className="flex items-center">
                                        <input
                                            id="is_default"
                                            type="checkbox"
                                            checked={data.is_default}
                                            onChange={(e) => setData('is_default', e.target.checked)}
                                            className="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                                        />
                                        <label htmlFor="is_default" className="ml-2 block text-sm text-gray-900">
                                            Establecer como idioma predeterminado
                                        </label>
                                    </div>
                                    <p className="text-xs text-gray-500 ml-6">
                                        El idioma predeterminado se usa cuando no se especifica otro
                                    </p>
                                </div>

                                {/* Vista previa */}
                                {(data.name || data.native_name || data.flag_emoji) && (
                                    <div className="bg-gray-50 p-4 rounded-md">
                                        <h4 className="text-sm font-medium text-gray-900 mb-2">Vista Previa</h4>
                                        <div className="flex items-center">
                                            <div className="flex-shrink-0 h-8 w-8">
                                                <div className="h-8 w-8 rounded-full bg-white border flex items-center justify-center text-sm">
                                                    {data.flag_emoji || <LanguageIcon className="h-5 w-5 text-gray-600" />}
                                                </div>
                                            </div>
                                            <div className="ml-3">
                                                <div className="text-sm font-medium text-gray-900">
                                                    {data.name || 'Nombre del idioma'}
                                                </div>
                                                <div className="text-sm text-gray-500">
                                                    {data.native_name || 'Nombre nativo'}
                                                </div>
                                            </div>
                                            {data.code && (
                                                <div className="ml-auto">
                                                    <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 font-mono">
                                                        {data.code.toUpperCase()}
                                                    </span>
                                                </div>
                                            )}
                                        </div>
                                    </div>
                                )}

                                {/* Botones */}
                                <div className="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                                    <Link
                                        href={route('admin.languages.index')}
                                        className="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                    >
                                        Cancelar
                                    </Link>
                                    <button
                                        type="submit"
                                        disabled={processing}
                                        className="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50"
                                    >
                                        {processing ? 'Creando...' : 'Crear Idioma'}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </AdminLayout>
    );
}
