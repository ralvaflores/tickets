<?php

namespace App\Helpers;

use App\Models\Translation;
use App\Models\Language;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;

class TranslationHelper
{
    /**
     * Get translation for a specific key and language.
     */
    public static function get(string $key, string $languageCode = null, string $fallback = null): string
    {
        // Si no se especifica idioma, usar el del usuario autenticado o español por defecto
        if (!$languageCode) {
            $languageCode = self::getUserLanguage();
        }

        // Buscar en caché primero
        $cacheKey = "translation.{$key}.{$languageCode}";
        
        $translatedText = Cache::remember($cacheKey, 3600, function () use ($key, $languageCode) {
            $translation = Translation::where('translation_key', $key)
                                    ->where('is_active', true)
                                    ->first();
            
            if (!$translation) {
                return null;
            }

            $translationText = $translation->getTextForLanguage($languageCode, true);
            
            return $translationText ? $translationText->translated_text : null;
        });

        // Si no se encontró traducción, intentar con español como fallback
        if (!$translatedText && $languageCode !== 'es') {
            $translatedText = self::get($key, 'es', null);
        }

        // Si aún no hay traducción, usar el fallback proporcionado o la clave
        return $translatedText ?? $fallback ?? $key;
    }

    /**
     * Get all translations for a specific category and language.
     */
    public static function getByCategory(string $category, string $languageCode = null): array
    {
        if (!$languageCode) {
            $languageCode = self::getUserLanguage();
        }

        $cacheKey = "translations.category.{$category}.{$languageCode}";
        
        return Cache::remember($cacheKey, 3600, function () use ($category, $languageCode) {
            $translations = Translation::byCategory($category)
                                     ->active()
                                     ->with(['translationTexts' => function ($query) use ($languageCode) {
                                         $query->where('language_code', $languageCode)
                                               ->where('is_approved', true);
                                     }])
                                     ->get();

            $result = [];
            foreach ($translations as $translation) {
                $translationText = $translation->translationTexts->first();
                if ($translationText) {
                    $result[$translation->translation_key] = $translationText->translated_text;
                }
            }

            return $result;
        });
    }

    /**
     * Get user's preferred language.
     */
    private static function getUserLanguage(): string
    {
        if (Auth::check()) {
            return Auth::user()->language_code ?? 'es';
        }

        return session('locale', 'es');
    }

    /**
     * Clear translation cache.
     */
    public static function clearCache(string $key = null, string $languageCode = null): void
    {
        if ($key && $languageCode) {
            Cache::forget("translation.{$key}.{$languageCode}");
        } elseif ($key) {
            // Limpiar todas las traducciones de una clave específica
            $languages = Language::active()->pluck('code');
            foreach ($languages as $lang) {
                Cache::forget("translation.{$key}.{$lang}");
            }
        } else {
            // Limpiar toda la caché de traducciones
            Cache::flush();
        }
    }

    /**
     * Check if a translation exists.
     */
    public static function exists(string $key): bool
    {
        return Translation::where('translation_key', $key)
                         ->where('is_active', true)
                         ->exists();
    }

    /**
     * Get translation with pluralization support.
     */
    public static function choice(string $key, int $count, string $languageCode = null): string
    {
        $translation = self::get($key, $languageCode);
        
        // Lógica simple de pluralización para español
        if ($languageCode === 'es' || !$languageCode) {
            return $count === 1 ? $translation : str_replace(['|singular|', '|plural|'], ['', 's'], $translation);
        }

        return $translation;
    }

    /**
     * Get all available languages for translations.
     */
    public static function getAvailableLanguages(): array
    {
        return Cache::remember('translation.languages', 3600, function () {
            return Language::active()->get(['code', 'name', 'native_name'])->toArray();
        });
    }

    /**
     * Set user's preferred language in session.
     */
    public static function setUserLanguage(string $languageCode): void
    {
        if (Language::where('code', $languageCode)->where('is_active', true)->exists()) {
            session(['locale' => $languageCode]);
            
            // Si el usuario está autenticado, actualizar su preferencia
            if (Auth::check()) {
                Auth::user()->update(['language_code' => $languageCode]);
            }
        }
    }
}
