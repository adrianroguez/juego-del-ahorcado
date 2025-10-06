<?php

/**
 * Clase Game
 * Responsable de gestionar la logica del juego del ahorcado
 */
class Game
{
    private string $word;
    private int $maxAttempts;
    private int $attemptsLeft;
    private array $usedLetters = [];

    /**
     * Constructor
     * @param string $word Palabra objetivo en mayusculas
     * @param int $maxAttempts Numero maximo de intentos
     * @param array|null $state Estado previo opcional
     */
    public function __construct(string $word, int $maxAttempts = 6, ?array $state = null)
    {
        $this->word = strtoupper($word);
        $this->maxAttempts = $maxAttempts;

        if ($state) {
            $this->attemptsLeft = $state['attemptsLeft'];
            $this->usedLetters = $state['usedLetters'];
        } else {
            $this->attemptsLeft = $maxAttempts;
        }
    }

    /**
     * Procesa una letra jugada
     * Resta un intento si la letra no esta en la palabra
     */
    public function guessLetter(string $letter): void
    {
        $letter = strtoupper($letter);
        if (in_array($letter, $this->usedLetters)) {
            return;
        }

        $this->usedLetters[] = $letter;
        if (strpos($this->word, $letter) === false) {
            $this->attemptsLeft--;
        }
    }

    /**
     * Devuelve la palabra oculta con guiones bajos y letras descubiertas
     */
    public function getMaskedWord(): string
    {
        $masked = '';
        foreach (str_split($this->word) as $char) {
            $masked .= in_array($char, $this->usedLetters) ? $char : '_';
        }
        return $masked;
    }

    /** Devuelve el numero de intentos restantes */
    public function getAttemptsLeft(): int
    {
        return $this->attemptsLeft;
    }

    /** Devuelve las letras usadas */
    public function getUsedLetters(): array
    {
        return $this->usedLetters;
    }

    /** Indica si el jugador gano */
    public function isWon(): bool
    {
        return $this->getMaskedWord() === $this->word;
    }

    /** Indica si el jugador perdio */
    public function isLost(): bool
    {
        return $this->attemptsLeft <= 0 && !$this->isWon();
    }

    /** Devuelve la palabra completa */
    public function getWord(): string
    {
        return $this->word;
    }

    /**
     * Serializa el estado actual del juego en un arreglo
     */
    public function toState(): array
    {
        return [
            'attemptsLeft' => $this->attemptsLeft,
            'usedLetters' => $this->usedLetters
        ];
    }
}
