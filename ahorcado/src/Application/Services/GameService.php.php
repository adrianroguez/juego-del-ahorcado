<?php

declare(strict_types=1);

namespace App\Application\Services;

use App\Domain\Entity\Game;
use App\Domain\Repository\GameRepositoryInterface;
use App\Domain\Repository\WordRepositoryInterface;

final class GameService
{
    public function __construct(
        private GameRepositoryInterface $gameRepo,
        private WordRepositoryInterface $wordRepo,
        private int $maxAttempts
    ) {}

    public function startNewGame(): Game
    {
        $id = uniqid('game_', true);
        $word = $this->wordRepo->randomWord();
        $game = new Game($id, $word, $this->maxAttempts);
        $this->gameRepo->save($game);
        return $game;
    }

    public function makeGuess(string $id, string $letter): Game
    {
        $game = $this->gameRepo->find($id);
        if (!$game) throw new \RuntimeException("Juego no encontrado");
        $game->guess($letter);
        $this->gameRepo->save($game);
        return $game;
    }

    public function getGame(string $id): ?Game
    {
        return $this->gameRepo->find($id);
    }
}
