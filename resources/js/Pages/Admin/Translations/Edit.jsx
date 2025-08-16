import React from 'react';
import { Head, Link, useForm } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';

export default function Edit({ auth, translation, categories, languages }) {
    const { data, setData, put, processing, errors } = useForm({
        translation_key: translation.translation_key || '',
        category: translation.category || '',
        description: translation.description || '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        put(route('admin.translations.update', translation.translation_id), {
            onSuccess: () => {
                // Redirigir a la vista de detalles después de actualizar
            },
        });
    };

    return (
        <AdminLayout
            title={`Editar: ${translation.translation_key}`}
            header={
                <div className="flex justify-between items-center">
                    <h2 className="font-semibold text-xl text-gray-800 leading-tight">
                        Editar Traducción: {translation.translation_key}
                    </h2>
                    <div className="flex space-x-2">
                        <Link
                            href={route('admin.translations.show', translation.translation_id)}
                            className="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700"
                        >
                            Ver Detalles
                        </Link>
                        <Link
                            href={route('admin.translations.index')}
                            className="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700"
                        >
                            Volver
                        </Link>
                    </div>
                </div>
            }
        >
            <Head title={`Editar: ${translation.translation_key}`} />

            <div className="py-12">
                <div className="max-w-4xl mx-auto sm:px-6 lg:px-8">
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div className="p-6">
                            <form onSubmit={handleSubmit} className="space-y-6">
                                {/* Información básica */}
                                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label htmlFor="translation_key" className="block text-sm font-medium text-gray-700 mb-1">
                                            Clave de Traducción *
                                        </label>
                                        <input
                                            type="text"
                                            id="translation_key"
                                            value={data.translation_key}
                                            onChange={(e) => setData('translation_key', e.target.value)}
                                            className="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                            placeholder="ej. nav.dashboard, auth.login"
                                            required
                                        />
                                        {errors.translation_key && (
                                            <p className="mt-1 text-sm text-red-600">{errors.translation_key}</p>
                                        )}
                                        <p className="mt-1 text-xs text-gray-500">
                                            Usa puntos para organizar jerárquicamente (ej. nav.dashboard, auth.login)
                                        </p>
                                    </div>

                                    <div>
                                        <label htmlFor="category" className="block text-sm font-medium text-gray-700 mb-1">
                                            Categoría *
                                        </label>
                                        <input
                                            type="text"
                                            id="category"
                                            value={data.category}
                                            onChange={(e) => setData('category', e.target.value)}
                                            className="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                            placeholder="ej. navigation, authentication, actions"
                                            list="categories"
                                            required
                                        />
                                        <datalist id="categories">
                                            {categories.map((category) => (
                                                <option key={category} value={category} />
                                            ))}
                                        </datalist>
                                        {errors.category && (
                                            <p className="mt-1 text-sm text-red-600">{errors.category}</p>
                                        )}
                                    </div>
                                </div>

                                <div>
                                    <label htmlFor="description" className="block text-sm font-medium text-gray-700 mb-1">
                                        Descripción
                                    </label>
                                    <textarea
                                        id="description"
                                        value={data.description}
                                        onChange={(e) => setData('description', e.target.value)}
                                        rows={3}
                                        className="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        placeholder="Descripción del uso o contexto de esta traducción..."
                                    />
                                    {errors.description && (
                                        <p className="mt-1 text-sm text-red-600">{errors.description}</p>
                                    )}
                                </div>

                                {/* Información sobre traducciones existentes */}
                                <div className="bg-blue-50 border border-blue-200 rounded-md p-4">
                                    <h3 className="text-sm font-medium text-blue-900 mb-2">
                                        Información sobre las Traducciones
                                    </h3>
                                    <p className="text-sm text-blue-700 mb-3">
                                        Para gestionar las traducciones específicas de cada idioma, ve a la página de detalles de esta traducción.
                                    </p>
                                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                        <div>
                                            <span className="font-medium text-blue-900">Idiomas traducidos:</span>
                                            <span className="ml-1 text-blue-700">
                                                {translation.translation_texts?.filter(t => t.is_approved).length || 0} de {languages.length}
                                            </span>
                                        </div>
                                        <div>
                                            <span className="font-medium text-blue-900">Pendientes:</span>
                                            <span className="ml-1 text-blue-700">
                                                {translation.translation_texts?.filter(t => !t.is_approved).length || 0}
                                            </span>
                                        </div>
                                        <div>
                                            <span className="font-medium text-blue-900">Completitud:</span>
                                            <span className="ml-1 text-blue-700">
                                                {(translation.completion_percentage || 0).toFixed(0)}%
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                {/* Resumen de traducciones existentes */}
                                {translation.translation_texts && translation.translation_texts.length > 0 && (
                                    <div>
                                        <h3 className="text-lg font-medium text-gray-900 mb-4">Traducciones Actuales</h3>
                                        <div className="space-y-3">
                                            {translation.translation_texts.map((text) => {
                                                const language = languages.find(l => l.code === text.language_code);
                                                return (
                                                    <div key={text.translation_text_id} className="border border-gray-200 rounded-lg p-3">
                                                        <div className="flex justify-between items-start mb-2">
                                                            <div className="flex items-center">
                                                                <span className="font-medium text-sm text-gray-900">
                                                                    {language?.name || text.language_code} ({text.language_code.toUpperCase()})
                                                                </span>
                                                                <span className={`ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${
                                                                    text.is_approved 
                                                                        ? 'bg-green-100 text-green-800' 
                                                                        : 'bg-yellow-100 text-yellow-800'
                                                                }`}>
                                                                    {text.is_approved ? 'Aprobado' : 'Pendiente'}
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <p className="text-sm text-gray-700 bg-gray-50 p-2 rounded">
                                                            {text.translated_text}
                                                        </p>
                                                        {text.translator && (
                                                            <p className="text-xs text-gray-500 mt-1">
                                                                Traducido por: {text.translator.first_name} {text.translator.last_name}
                                                            </p>
                                                        )}
                                                    </div>
                                                );
                                            })}
                                        </div>
                                    </div>
                                )}

                                {/* Botones de acción */}
                                <div className="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                                    <Link
                                        href={route('admin.translations.show', translation.translation_id)}
                                        className="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                    >
                                        Cancelar
                                    </Link>
                                    <button
                                        type="submit"
                                        disabled={processing}
                                        className="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed"
                                    >
                                        {processing ? 'Actualizando...' : 'Actualizar Traducción'}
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
