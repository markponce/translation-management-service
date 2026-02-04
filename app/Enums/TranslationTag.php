<?php

namespace App\Enums;

enum TranslationTag: string
{
    case Mobile = 'mobile';
    case Desktop = 'desktop';
    case Web = 'web';

    public static function list(): array
    {
        return array_column(self::cases(), 'value');
    }
}
