import React, { useState } from 'react';
import { Head, Link, router, useForm } from '@inertiajs/react';
import AdminLayout from '@/Layouts/AdminLayout';
import { 
    PencilIcon, 
    TrashIcon, 
    CheckCircleIcon, 
    XCircleIcon,
    PlusIcon,
    LanguageIcon
} from '@heroicons/react/24/outline';

export default function Show({ auth, translation, languages, permissions }) {
    const [editingText, setEditingText] = useState(null);
    
    const { data, setData, post, processing, errors, reset } = useForm({
        language_code: '',
        translated_text: '',
    });

    const handleAddTranslation = (e) => {
        e.preventDefault();
        post(route('admin.translations.update-text', translation.translation_id), {
            onSuccess: () => {
                reset();
                setEditingText(null);
            },
        });
    };

    const handleApprove = (textId) => {
        router.patch(route('admin.translation-texts.approve', textId), {}, {
            preserveScroll: true,
        });
    };

    const handleReject = (textId) => {
        router.patch(route('admin.translation-texts.reject', textId), {}, {
            preserveScroll: true,
        });
    };

    const getLanguageText = (languageCode) => {
        return translation.translation_texts?.find(text => text.language_code === languageCode);
    };

    const getStatusBadge = (text) => {
        if (!text) {
            return (
                <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                    Sin traducir
                </span>
            );
        }
        
        if (text.is_approved) {
            return (
                <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    <CheckCircleIcon className="w-4 h-4 mr-1" />
                    Aprobado
                </span>
            );
        } else {
            return (
                <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                    <XCircleIcon className="w-4 h-4 mr-1" />
                    Pendiente
                </span>
            );
        }
    };

    return (
        <AdminLayout
            title={`Traducción: ${translation.translation_key}`}
            header={
                <div className="flex justify-between items-center">
                    <h2 className="font-semibold text-xl text-gray-800 leading-tight">
                        Traducción: {translation.translation_key}
                    </h2>
                    <div className="flex space-x-2">
                        {permissions.can_update && (
                            <Link
                                href={route('admin.translations.edit', translation.translation_id)}
                                className="inline-flex items-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-700"
                            >
                                <PencilIcon className="w-4 h-4 mr-2" />
                                Editar
                            </Link>
                        )}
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
            <Head title={`Traducción: ${translation.translation_key}`} />

            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    {/* Información de la traducción */}
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                        <div className="p-6">
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <h3 className="text-lg font-medium text-gray-900 mb-4">Información General</h3>
                                    <dl className="space-y-3">
                                        <div>
                                            <dt className="text-sm font-medium text-gray-500">Clave</dt>
                                            <dd className="text-sm text-gray-900 font-mono bg-gray-100 px-2 py-1 rounded">
                                                {translation.translation_key}
                                            </dd>
                                        </div>
                                        <div>
                                            <dt className="text-sm font-medium text-gray-500">Categoría</dt>
                                            <dd className="text-sm text-gray-900">
                                                <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                    {translation.category}
                                                </span>
                                            </dd>
                                        </div>
                                        {translation.description && (
                                            <div>
                                                <dt className="text-sm font-medium text-gray-500">Descripción</dt>
                                                <dd className="text-sm text-gray-900">{translation.description}</dd>
                                            </div>
                                        )}
                                    </dl>
                                </div>
                                <div>
                                    <h3 className="text-lg font-medium text-gray-900 mb-4">Estadísticas</h3>
                                    <dl className="space-y-3">
                                        <div>
                                            <dt className="text-sm font-medium text-gray-500">Completitud</dt>
                                            <dd className="text-sm text-gray-900">
                                                <div className="flex items-center">
                                                    <div className="flex-1 bg-gray-200 rounded-full h-2 mr-3">
                                                        <div 
                                                            className="bg-green-600 h-2 rounded-full" 
                                                            style={{ width: `${translation.completion_percentage || 0}%` }}
                                                        ></div>
                                                    </div>
                                                    <span className="text-sm font-medium">
                                                        {(translation.completion_percentage || 0).toFixed(0)}%
                                                    </span>
                                                </div>
                                            </dd>
                                        </div>
                                        <div>
                                            <dt className="text-sm font-medium text-gray-500">Idiomas traducidos</dt>
                                            <dd className="text-sm text-gray-900">
                                                {translation.translation_texts?.filter(t => t.is_approved).length || 0} de {languages.length}
                                            </dd>
                                        </div>
                                        <div>
                                            <dt className="text-sm font-medium text-gray-500">Pendientes de aprobación</dt>
                                            <dd className="text-sm text-gray-900">
                                                {translation.translation_texts?.filter(t => !t.is_approved).length || 0}
                                            </dd>
                                        </div>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    {/* Traducciones por idioma */}
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div className="p-6">
                            <div className="flex justify-between items-center mb-6">
                                <h3 className="text-lg font-medium text-gray-900">Traducciones por Idioma</h3>
                                {permissions.can_translate && (
                                    <button
                                        onClick={() => setEditingText('new')}
                                        className="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700"
                                    >
                                        <PlusIcon className="w-4 h-4 mr-2" />
                                        Agregar Traducción
                                    </button>
                                )}
                            </div>

                            <div className="space-y-6">
                                {languages.map((language) => {
                                    const text = getLanguageText(language.code);
                                    return (
                                        <div key={language.code} className="border border-gray-200 rounded-lg p-4">
                                            <div className="flex justify-between items-start mb-3">
                                                <div className="flex items-center">
                                                    <LanguageIcon className="w-5 h-5 text-gray-400 mr-2" />
                                                    <div>
                                                        <h4 className="text-sm font-medium text-gray-900">
                                                            {language.name} ({language.code.toUpperCase()})
                                                        </h4>
                                                        {language.native_name && language.native_name !== language.name && (
                                                            <p className="text-xs text-gray-500">{language.native_name}</p>
                                                        )}
                                                    </div>
                                                </div>
                                                <div className="flex items-center space-x-2">
                                                    {getStatusBadge(text)}
                                                    {text && permissions.can_approve && !text.is_approved && (
                                                        <div className="flex space-x-1">
                                                            <button
                                                                onClick={() => handleApprove(text.translation_text_id)}
                                                                className="text-green-600 hover:text-green-900"
                                                                title="Aprobar"
                                                            >
                                                                <CheckCircleIcon className="w-4 h-4" />
                                                            </button>
                                                            <button
                                                                onClick={() => handleReject(text.translation_text_id)}
                                                                className="text-red-600 hover:text-red-900"
                                                                title="Rechazar"
                                                            >
                                                                <XCircleIcon className="w-4 h-4" />
                                                            </button>
                                                        </div>
                                                    )}
                                                    {permissions.can_translate && (
                                                        <button
                                                            onClick={() => {
                                                                setEditingText(language.code);
                                                                setData({
                                                                    language_code: language.code,
                                                                    translated_text: text?.translated_text || '',
                                                                });
                                                            }}
                                                            className="text-indigo-600 hover:text-indigo-900"
                                                            title="Editar traducción"
                                                        >
                                                            <PencilIcon className="w-4 h-4" />
                                                        </button>
                                                    )}
                                                </div>
                                            </div>

                                            {editingText === language.code ? (
                                                <form onSubmit={handleAddTranslation} className="space-y-3">
                                                    <textarea
                                                        value={data.translated_text}
                                                        onChange={(e) => setData('translated_text', e.target.value)}
                                                        rows={3}
                                                        className="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                                        placeholder={`Traducción en ${language.name}...`}
                                                        required
                                                    />
                                                    {errors.translated_text && (
                                                        <p className="text-sm text-red-600">{errors.translated_text}</p>
                                                    )}
                                                    <div className="flex space-x-2">
                                                        <button
                                                            type="submit"
                                                            disabled={processing}
                                                            className="px-3 py-1 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700 disabled:opacity-50"
                                                        >
                                                            {processing ? 'Guardando...' : 'Guardar'}
                                                        </button>
                                                        <button
                                                            type="button"
                                                            onClick={() => {
                                                                setEditingText(null);
                                                                reset();
                                                            }}
                                                            className="px-3 py-1 bg-gray-300 text-gray-700 text-sm rounded hover:bg-gray-400"
                                                        >
                                                            Cancelar
                                                        </button>
                                                    </div>
                                                </form>
                                            ) : (
                                                <div>
                                                    {text ? (
                                                        <div className="space-y-2">
                                                            <p className="text-sm text-gray-900 bg-gray-50 p-3 rounded">
                                                                {text.translated_text}
                                                            </p>
                                                            <div className="text-xs text-gray-500">
                                                                {text.translator && (
                                                                    <span>
                                                                        Traducido por: {text.translator.first_name} {text.translator.last_name}
                                                                    </span>
                                                                )}
                                                                {text.approved_by && (
                                                                    <span className="ml-4">
                                                                        Aprobado por: {text.approver?.first_name} {text.approver?.last_name}
                                                                    </span>
                                                                )}
                                                            </div>
                                                        </div>
                                                    ) : (
                                                        <p className="text-sm text-gray-500 italic">
                                                            Sin traducción disponible
                                                        </p>
                                                    )}
                                                </div>
                                            )}
                                        </div>
                                    );
                                })}

                                {/* Formulario para nueva traducción */}
                                {editingText === 'new' && (
                                    <div className="border border-gray-200 rounded-lg p-4 bg-blue-50">
                                        <h4 className="text-sm font-medium text-gray-900 mb-3">Nueva Traducción</h4>
                                        <form onSubmit={handleAddTranslation} className="space-y-3">
                                            <select
                                                value={data.language_code}
                                                onChange={(e) => setData('language_code', e.target.value)}
                                                className="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                                required
                                            >
                                                <option value="">Seleccionar idioma...</option>
                                                {languages.filter(lang => !getLanguageText(lang.code)).map((language) => (
                                                    <option key={language.code} value={language.code}>
                                                        {language.name} ({language.code.toUpperCase()})
                                                    </option>
                                                ))}
                                            </select>
                                            {errors.language_code && (
                                                <p className="text-sm text-red-600">{errors.language_code}</p>
                                            )}
                                            <textarea
                                                value={data.translated_text}
                                                onChange={(e) => setData('translated_text', e.target.value)}
                                                rows={3}
                                                className="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                                placeholder="Texto traducido..."
                                                required
                                            />
                                            {errors.translated_text && (
                                                <p className="text-sm text-red-600">{errors.translated_text}</p>
                                            )}
                                            <div className="flex space-x-2">
                                                <button
                                                    type="submit"
                                                    disabled={processing}
                                                    className="px-3 py-1 bg-indigo-600 text-white text-sm rounded hover:bg-indigo-700 disabled:opacity-50"
                                                >
                                                    {processing ? 'Guardando...' : 'Guardar'}
                                                </button>
                                                <button
                                                    type="button"
                                                    onClick={() => {
                                                        setEditingText(null);
                                                        reset();
                                                    }}
                                                    className="px-3 py-1 bg-gray-300 text-gray-700 text-sm rounded hover:bg-gray-400"
                                                >
                                                    Cancelar
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                )}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </AdminLayout>
    );
}
