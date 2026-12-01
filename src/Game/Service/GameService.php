<?php

namespace App\Game\Service;

use App\Core\Exception\DomainLogicalException;
use App\Game\Entity\Game;
use App\Game\Enum\Language;
use App\Game\Repository\GameRepositoryInterface;
use App\Game\Repository\WordRepositoryInterface;

class GameService implements GameServiceInterface
{
    private const MAX_PLAYERS = 8;

    public function __construct(
        private GameRepositoryInterface $gameRepository,
        private WordRepositoryInterface $wordRepository,
    ) {
    }

    public function createGame(string $id, string $summaryType, int $maxPlayers, int $durationSeconds, string $language = 'ru'): Game
    {
        if ($maxPlayers < 1 || $maxPlayers > self::MAX_PLAYERS) {
            throw new DomainLogicalException('maxPlayers must be an integer from 1 to 8.');
        }

        $selectedLanguage = Language::from($language);
        $sessionWord = $this->wordRepository->getRandomSessionWord($selectedLanguage);
        if ($sessionWord === '') {
            throw new DomainLogicalException('Word dictionary for this language is empty.');
        }

        $game = new Game(
            $id,
            $sessionWord,
            $summaryType,
            $maxPlayers,
            $durationSeconds,
            [],
            $selectedLanguage,
        );
        $this->gameRepository->save($game);

        return $game;
    }

    public function findGameById(string $id): ?Game
    {
        return $this->gameRepository->find($id);
    }

    public function addPlayer(string $gameId, string $playerToken, string $nickname = ''): Game
    {
        return $this->gameRepository->addPlayer($gameId, $playerToken, $nickname);
    }

    public function removePlayer(string $gameId, string $playerToken): Game
    {
        return $this->gameRepository->removePlayer($gameId, $playerToken);
    }

    public function getAvailableGames(?string $summaryType = null): array
    {
        return $this->gameRepository->findAvailable($summaryType);
    }

    public function deleteGame(string $id): void
    {
        $this->gameRepository->delete($id);
    }
}