<?php

declare(strict_types=1);

namespace App\Domain\Entity;

final class Game
{
    public string $id;
    private string $word;
    private array $guesses;
    private int $maxAttempts;
    private string $status; // playing | won | lost

    public function __construct(string $id, string $word, int $maxAttempts, array $guesses = [], string $status = 'playing')
    {
        $this->id = $id;
        $this->word = strtoupper($word);
        $this->maxAttempts = $maxAttempts;
        $this->guesses = $guesses;
        $this->status = $status;
    }

    public function guess(string $letter): void
    {
        if ($this->status !== 'playing') return;

        $letter = strtoupper($letter);
        if (!in_array($letter, $this->guesses)) {
            $this->guesses[] = $letter;
        }

        if ($this->maskedWord() === $this->word) {
            $this->status = 'won';
        } elseif ($this->remainingAttempts() <= 0) {
            $this->status = 'lost';
        }
    }

    public function maskedWord(): string
    {
        $mask = '';
        foreach (str_split($this->word) as $ch) {
            $mask .= in_array($ch, $this->guesses) ? $ch : '_';
        }
        return $mask;
    }

    public function remainingAttempts(): int
    {
        $wrong = 0;
        foreach ($this->guesses as $guess) {
            if (strpos($this->word, $guess) === false) $wrong++;
        }
        return $this->maxAttempts - $wrong;
    }

    public function status(): string
    {
        return $this->status;
    }

    public function usedLetters(): array
    {
        return $this->guesses;
    }

    public function word(): string
    {
        return $this->word;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'word' => $this->word,
            'guesses' => $this->guesses,
            'maxAttempts' => $this->maxAttempts,
            'status' => $this->status,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['id'],
            $data['word'],
            (int)$data['maxAttempts'],
            $data['guesses'] ?? [],
            $data['status'] ?? 'playing'
        );
    }
}
