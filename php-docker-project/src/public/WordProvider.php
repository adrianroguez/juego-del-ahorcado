<?php

/**
 * Clase WordProvider
 * Responsable de proveer palabras para el juego
 */
class WordProvider
{
    private string $filePath;

    /** Constructor que define la ruta del archivo de palabras */
    public function __construct(string $filePath)
    {
        $this->filePath = $filePath;
    }

    /**
     * Devuelve una palabra aleatoria del archivo
     */
    public function randomWord(): string
    {
        $words = file($this->filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $word = $words[array_rand($words)];
        $word = strtoupper($this->removeAccents($word));
        return trim($word);
    }

    /**
     * Elimina tildes y caracteres especiales del texto
     */
    private function removeAccents(string $text): string
    {
        return strtr($text, [
            'Á' => 'A',
            'É' => 'E',
            'Í' => 'I',
            'Ó' => 'O',
            'Ú' => 'U',
            'Ü' => 'U',
            'Ñ' => 'N'
        ]);
    }
}
