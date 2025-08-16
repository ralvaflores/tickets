import React, { useState } from 'react';
import { Head, Link, useForm } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import { PlusIcon, TrashIcon } from '@heroicons/react/24/outline';

export default function Create({ auth, categories, languages }) {
    const [translationTexts, setTranslationTexts] = useState([
        { language_code: 'es', translated_text: '' }
    ]);

    const { data, setData, post, processing, errors } = useForm({
        translation_key: '',
        category: '',
        description: '',
        texts: translationTexts,
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        post(route('admin.translations.store'), {
            onSuccess: () => {
                // Redirigir al índice después de crear exitosamente
            },
        });
    };

    const addTranslationText = () => {
        const availableLanguages = languages.filter(lang => 
            !translationTexts.some(text => text.language_code === lang.code)
        );
        
        if (availableLanguages.length > 0) {
            const newTexts = [...translationTexts, { 
                language_code: availableLanguages[0].code, 
                translated_text: '' 
            }];
            setTranslationTexts(newTexts);
            setData('texts', newTexts);
        }
    };

    const removeTranslationText = (index) => {
        if (translationTexts.length > 1) {
            const newTexts = translationTexts.filter((_, i) => i !== index);
            setTranslationTexts(newTexts);
            setData('texts', newTexts);
        }
    };

    const updateTranslationText = (index, field, value) => {
        const newTexts = translationTexts.map((text, i) => 
            i === index ? { ...text, [field]: value } : text
        );
        setTranslationTexts(newTexts);
        setData('texts', newTexts);
    };

    const getAvailableLanguages = (currentIndex) => {
        return languages.filter(lang => 
            !translationTexts.some((text, index) => 
                text.language_code === lang.code && index !== currentIndex
            )
        );
    };

    return (
        <AdminLayout
            title="Nueva Traducción"
            header={
                <div className="flex justify-between items-center">
                    <h2 className="font-semibold text-xl text-gray-800 leading-tight">
                        Nueva Traducción
                    </h2>
                    <Link
                        href={route('admin.translations.index')}
                        className="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700"
                    >
                        Volver
                    </Link>
                </div>
            }
        >
            <Head title="Nueva Traducción" />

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
                                        rows={2}
                                        className="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        placeholder="Descripción del uso o contexto de esta traducción..."
                                    />
                                    {errors.description && (
                                        <p className="mt-1 text-sm text-red-600">{errors.description}</p>
                                    )}
                                </div>

                                {/* Traducciones */}
                                <div>
                                    <div className="flex justify-between items-center mb-4">
                                        <h3 className="text-lg font-medium text-gray-900">Traducciones</h3>
                                        <button
                                            type="button"
                                            onClick={addTranslationText}
                                            disabled={translationTexts.length >= languages.length}
                                            className="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed"
                                        >
                                            <PlusIcon className="w-4 h-4 mr-1" />
                                            Agregar Idioma
                                        </button>
                                    </div>

                                    <div className="space-y-4">
                                        {translationTexts.map((text, index) => (
                                            <div key={index} className="border border-gray-200 rounded-lg p-4">
                                                <div className="flex justify-between items-start mb-3">
                                                    <h4 className="text-sm font-medium text-gray-900">
                                                        Traducción #{index + 1}
                                                    </h4>
                                                    {translationTexts.length > 1 && (
                                                        <button
                                                            type="button"
                                                            onClick={() => removeTranslationText(index)}
                                                            className="text-red-600 hover:text-red-900"
                                                        >
                                                            <TrashIcon className="w-4 h-4" />
                                                        </button>
                                                    )}
                                                </div>

                                                <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                                                    <div>
                                                        <label className="block text-sm font-medium text-gray-700 mb-1">
                                                            Idioma *
                                                        </label>
                                                        <select
                                                            value={text.language_code}
                                                            onChange={(e) => updateTranslationText(index, 'language_code', e.target.value)}
                                                            className="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                                            required
                                                        >
                                                            <option value="">Seleccionar...</option>
                                                            {getAvailableLanguages(index).map((language) => (
                                                                <option key={language.code} value={language.code}>
                                                                    {language.name} ({language.code.toUpperCase()})
                                                                </option>
                                                            ))}
                                                        </select>
                                                        {errors[`texts.${index}.language_code`] && (
                                                            <p className="mt-1 text-sm text-red-600">
                                                                {errors[`texts.${index}.language_code`]}
                                                            </p>
                                                        )}
                                                    </div>

                                                    <div className="md:col-span-2">
                                                        <label className="block text-sm font-medium text-gray-700 mb-1">
                                                            Texto Traducido *
                                                        </label>
                                                        <textarea
                                                            value={text.translated_text}
                                                            onChange={(e) => updateTranslationText(index, 'translated_text', e.target.value)}
                                                            rows={2}
                                                            className="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                                            placeholder="Texto en el idioma seleccionado..."
                                                            required
                                                        />
                                                        {errors[`texts.${index}.translated_text`] && (
                                                            <p className="mt-1 text-sm text-red-600">
                                                                {errors[`texts.${index}.translated_text`]}
                                                            </p>
                                                        )}
                                                    </div>
                                                </div>
                                            </div>
                                        ))}
                                    </div>

                                    {errors.texts && (
                                        <p className="mt-2 text-sm text-red-600">{errors.texts}</p>
                                    )}
                                </div>

                                {/* Botones de acción */}
                                <div className="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                                    <Link
                                        href={route('admin.translations.index')}
                                        className="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                                    >
                                        Cancelar
                                    </Link>
                                    <button
                                        type="submit"
                                        disabled={processing}
                                        className="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed"
                                    >
                                        {processing ? 'Creando...' : 'Crear Traducción'}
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
