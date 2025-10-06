<?php

/**
 * Clase Storage
 * Responsable de almacenar el estado del juego en la sesion
 */
class Storage
{
    private string $key;

    /** Constructor: inicia sesion y crea el espacio de datos */
    public function __construct(string $key = 'ahorcado')
    {
        session_start();
        $this->key = $key;
        if (!isset($_SESSION[$this->key])) {
            $_SESSION[$this->key] = [];
        }
    }

    /** Obtiene un valor desde la sesion */
    public function get(string $name, $default = null)
    {
        return $_SESSION[$this->key][$name] ?? $default;
    }

    /** Guarda un valor en la sesion */
    public function set(string $name, $value): void
    {
        $_SESSION[$this->key][$name] = $value;
    }

    /** Reinicia el estado almacenado */
    public function reset(): void
    {
        unset($_SESSION[$this->key]);
    }
}
