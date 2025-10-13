<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Repository\WordRepositoryInterface;

final class JsonWordRepository implements WordRepositoryInterface
{
    public function __construct(private string $file) {}

    public function randomWord(): string
    {
        $data = json_decode(file_get_contents($this->file), true);
        $words = $data['words'] ?? [];
        if (!$words) throw new \RuntimeException('No hay palabras en words.json');
        return (string)$words[array_rand($words)];
    }
}
