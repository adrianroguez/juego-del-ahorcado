<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Entity\Game;
use App\Domain\Repository\GameRepositoryInterface;

final class JsonGameRepository implements GameRepositoryInterface
{
    public function __construct(private string $file)
    {
        if (!is_file($this->file)) {
            file_put_contents($this->file, json_encode(['games' => []], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }
    }

    public function save(Game $game): void
    {
        $data = $this->readAll();
        $data['games'][$game->id] = $game->toArray();
        $this->writeAll($data);
    }

    public function find(string $id): ?Game
    {
        $data = $this->readAll();
        return isset($data['games'][$id]) ? Game::fromArray($data['games'][$id]) : null;
    }

    private function readAll(): array
    {
        $json = file_get_contents($this->file);
        return $json ? json_decode($json, true) : ['games' => []];
    }

    private function writeAll(array $data): void
    {
        file_put_contents($this->file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}
