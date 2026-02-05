<?php

namespace App\Services;

use App\Models\Locale;
use App\Models\Tag;
use App\Models\Translation;
use App\Models\TranslationKey;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;

class TranslationService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {

    }

    public function search(array $filters)
    {
        return Translation::query()
            ->with(['translationKey', 'translationKey.tags', 'locale']) // Eager load to prevent N+1

            // 1. Filter by Tag (Exact Match)
            // Strategy: Filter by relation existence.
            ->when(!empty($filters['tag']), function (Builder $q) use ($filters) {
                $q->whereHas('translationKey.tags', function ($tagQuery) use ($filters) {
                    $tagQuery->where('name', $filters['tag']);
                });
            })

            // 2. Filter by Key (Prefix Match)
            // Strategy: 'LIKE start%' uses the B-Tree index effectively.
            ->when(!empty($filters['key']), function (Builder $q) use ($filters) {
                $q->whereHas('translationKey', function ($keyQuery) use ($filters) {
                    $keyQuery->where('name', 'LIKE', $filters['key'] . '%');
                });
            })

            // 3. Filter by Content (Full-Text Search)
            // Strategy: Use FullText if available (MySQL), fallback for testing.
            ->when(!empty($filters['content']), function (Builder $q) use ($filters) {
                // Check if using MySQL/Postgres for FullText capability
                if ($this->supportsFullText()) {
                    $q->whereFullText('content', $filters['content']);
                } else {
                    // Fallback for SQLite testing
                    $q->where('content', 'LIKE', '%' . $filters['content'] . '%');
                }
            })

            // 4. Optimization: Always limit results
            // Returning 100k rows will crash the browser/API regardless of DB speed.
            ->paginate(50);
    }

    private function supportsFullText(): bool
    {
        return DB::connection()->getDriverName() !== 'sqlite';
    }

    public function createOrUpdate(array $data): TranslationKey
    {
        return DB::transaction(function () use ($data) {

            // 1. Find or Create the Key
            $key = TranslationKey::firstOrCreate(
                ['name' => $data['key']]
            );

            // 2. Handle Tags (Syncing)
            if (!empty($data['tags'])) {
                $tagIds = [];
                foreach ($data['tags'] as $tagName) {
                    // Efficiently find/create tags
                    $tag = Tag::firstOrCreate(['name' => $tagName]);
                    $tagIds[] = $tag->id;
                }
                // Sync without detaching creates a union of tags (optional: use sync() to overwrite)
                $key->tags()->syncWithoutDetaching($tagIds);
            }

            // 3. Handle Translations (Upsert)
            // Pre-fetch locale IDs to avoid queries inside the loop
            $locales = Locale::whereIn('code', array_column($data['content'], 'locale'))
                             ->pluck('id', 'code');

            foreach ($data['content'] as $contentData) {
                $localeCode = $contentData['locale'];

                if (!isset($locales[$localeCode])) {
                    continue; // Skip invalid locales
                }

                Translation::updateOrCreate(
                    [
                        'translation_key_id' => $key->id,
                        'locale_id' => $locales[$localeCode],
                    ],
                    [
                        'content' => $contentData['value']
                    ]
                );

                // 4. Performance: Invalidate specific cache tags
                // If you are caching JSON exports, clear only the relevant language
                // Cache:tags(['translations'])->forget("export_{$localeCode}");
            }

            return $key;
        });
    }

    public function getByTranslationKey(string $translationKeyId)
    {
        return Translation::query()->with(['translationKey', 'translationKey.tags', 'locale'])
        ->whereHas('translationKey', function ($tagQuery) use ($translationKeyId) {
            $tagQuery->where('id', $translationKeyId);
        })->paginate(50);
    }


}
