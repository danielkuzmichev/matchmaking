<?php

namespace App\Game\Enum;

enum Language: string
{
    case RUSSIAN = 'ru';
    case ENGLISH = 'en';
    case TURKISH = 'tr';

    public function dictionaryKey(string $bucket): string
    {
        return sprintf('words:%s:%s', $this->value, $bucket);
    }
}
