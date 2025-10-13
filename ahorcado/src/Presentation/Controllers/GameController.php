<?php

declare(strict_types=1);

namespace App\Presentation\Controllers;

use App\Application\Services\GameService;
use App\Infrastructure\Persistence\JsonGameRepository;
use App\Infrastructure\Persistence\JsonWordRepository;

final class GameController
{
    private GameService $service;

    public function __construct(private array $config)
    {
        $gameRepo = new JsonGameRepository($config['storage']['games_file']);
        $wordRepo = new JsonWordRepository($config['storage']['words_file']);
        $this->service = new GameService($gameRepo, $wordRepo, (int)$config['game']['max_attempts']);
    }

    public function handle(): void
    {
        session_start();
        $gameId = $_SESSION['game_id'] ?? null;

        if (!$gameId) {
            $game = $this->service->startNewGame();
            $_SESSION['game_id'] = $game->id;
        } else {
            $game = $this->service->getGame($gameId);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['letra'])) {
            $letra = strtoupper(trim($_POST['letra']));
            $game = $this->service->makeGuess($gameId, $letra);
        }

        if ($game->status() === 'playing') {
            require __DIR__ . '/../Views/game_view.php';
        } else {
            require __DIR__ . '/../Views/result_view.php';
            session_destroy(); // fin del juego
        }
    }
}
