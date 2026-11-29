<?php

namespace App\Game\Entity;

use App\Game\Enum\Language;

class Game
{
    public function __construct(
        private string $id,
        private string $word,
        private string $summaryType,
        private int    $maxPlayers,
        private int    $durationSeconds,
        private array  $players,
        private Language $language = Language::RUSSIAN,
    ) {
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getWord(): string
    {
        return $this->word;
    }

    public function getSummaryType(): string
    {
        return $this->summaryType;
    }

    public function getPlayers(): array
    {
        return $this->players;
    }

    public function getMaxPlayers(): int
    {
        return $this->maxPlayers;
    }

    public function getDurationSeconds(): int
    {
        return $this->durationSeconds;
    }

    public function getLanguage(): Language
    {
        return $this->language;
    }

    public function hasPlayer(string $playerToken): bool
    {
        foreach ($this->players as $player) {
            if ($player->getId() === $playerToken) {
                return true;
            }
        }

        return false;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'word' => $this->word,
            'summary_type' => $this->summaryType,
            'max_players' => $this->maxPlayers,
            'duration_seconds' => $this->durationSeconds,
            'language' => $this->language->value,
            'players' => array_map(fn ($player) => $player->toArray(), $this->players)
        ];
    }

    public function toJson(): string
    {
        return json_encode($this->toArray(), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    }

    /**
     * @throws Exception
     */
    public static function fromArray(array $data): self
    {
        $players = array_map(
            fn ($playerData) => Player::fromArray($playerData),
            $data['players'] ?? []
        );

        return new self(
            $data['id'],
            $data['word'],
            $data['summary_type'],
            $data['max_players'],
            $data['duration_seconds'] ?? 60,
            $players,
            Language::tryFrom((string) ($data['language'] ?? '')) ?? Language::RUSSIAN,
        );
    }

    public function setPlayerByKey(string $id, Player $player): self
    {
        $this->players[$id] = $player;

        return $this;
    }

    public function getPlayerByKey(string $id): ?Player
    {
        return $this->players[$id];
    }

    public function removePlayerById(string $id): self
    {
        unset($this->players[$id]);

        return $this;
    }
}
