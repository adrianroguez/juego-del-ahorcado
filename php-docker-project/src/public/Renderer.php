<?php

/**
 * Clase Renderer
 * Responsable de mostrar el dibujo ASCII del ahorcado
 */
class Renderer
{
    /**
     * Devuelve el dibujo segun los intentos restantes
     */
    public static function ascii(int $attemptsLeft): string
    {
        $states = [
            6 => "
  +---+
  |   |
      |
      |
      |
      |
========= ",
            5 => "
  +---+
  |   |
  O   |
      |
      |
      |
========= ",
            4 => "
  +---+
  |   |
  O   |
  |   |
      |
      |
========= ",
            3 => "
  +---+
  |   |
  O   |
 /|   |
      |
      |
========= ",
            2 => "
  +---+
  |   |
  O   |
 /|\\  |
      |
      |
========= ",
            1 => "
  +---+
  |   |
  O   |
 /|\\  |
 /    |
      |
========= ",
            0 => "
  +---+
  |   |
  O   |
 /|\\  |
 / \\  |
      |
========= "
        ];
        return '<pre>' . $states[$attemptsLeft] . '</pre>';
    }
}
