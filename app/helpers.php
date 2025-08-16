<?php

use App\Helpers\TranslationHelper;

if (!function_exists('__t')) {
    /**
     * Get translation for a specific key.
     *
     * @param string $key
     * @param string|null $languageCode
     * @param string|null $fallback
     * @return string
     */
    function __t(string $key, string $languageCode = null, string $fallback = null): string
    {
        return TranslationHelper::get($key, $languageCode, $fallback);
    }
}

if (!function_exists('__tc')) {
    /**
     * Get translations by category.
     *
     * @param string $category
     * @param string|null $languageCode
     * @return array
     */
    function __tc(string $category, string $languageCode = null): array
    {
        return TranslationHelper::getByCategory($category, $languageCode);
    }
}

if (!function_exists('__choice')) {
    /**
     * Get translation with pluralization.
     *
     * @param string $key
     * @param int $count
     * @param string|null $languageCode
     * @return string
     */
    function __choice(string $key, int $count, string $languageCode = null): string
    {
        return TranslationHelper::choice($key, $count, $languageCode);
    }
}
