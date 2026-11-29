<?php

namespace App\Game\Service;

use App\Game\Entity\Game;
use App\Game\Enum\Language;

interface WordServiceInterface
{
    public function check(string $word, Language $language): bool;

    public function score(string $word, string $playerToken, Game $game): mixed;

    public function checkLetters(string $checkedWord, string $targetWord): bool;
}
