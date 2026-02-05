<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class TranslationExportService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function getExportForLocale(string $localeCode, ?string $tagName = null): array
    {
        $query = DB::table('translations')
            ->join('translation_keys', 'translations.translation_key_id', '=', 'translation_keys.id')
            ->join('locales', 'translations.locale_id', '=', 'locales.id')
            ->where('locales.code', $localeCode);

        // 2. Conditional Join for Tags
        if ($tagName) {
            $query->Join('tag_translation_key', 'translation_keys.id', '=', 'tag_translation_key.translation_key_id')
                  ->Join('tags', 'tag_translation_key.tag_id', '=', 'tags.id')
                  ->where('tags.name', $tagName);
        }

        return $query->select('translation_keys.name as key', 'translations.content as value')
            ->pluck('value', 'key')
            ->toArray();
    }
}
