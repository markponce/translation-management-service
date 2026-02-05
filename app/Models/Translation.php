<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Translation extends Model
{
    /** @use HasFactory<\Database\Factories\TranslationsFactory> */
    use HasFactory;

    protected $fillable = [
        'locale_id',
        'translation_key_id',
        'content',
    ];

    public function translationKey()
    {
        return $this->belongsTo(TranslationKey::class);
    }

    public function locale()
    {
        return $this->belongsTo(Locale::class);
    }
}
