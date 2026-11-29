<?php

namespace App\Game\Repository;

use App\Game\Enum\Language;

interface WordRepositoryInterface
{
    public function exists(string $word, Language $language): bool;

    public function getRandomSessionWord(Language $language): string;
}
