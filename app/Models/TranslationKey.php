<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TranslationKey extends Model
{
    /** @use HasFactory<\Database\Factories\TranslationKeyFactory> */
    use HasFactory;

    protected $fillable = ['name'];

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'tag_translation_key');
    }

    /**
     * Get the actual localized text for this key.
     */
    public function translations(): HasMany
    {
        return $this->hasMany(Translation::class);
    }

}
