<?php
require_once 'Game.php';
require_once 'WordProvider.php';
require_once 'Storage.php';
require_once 'Renderer.php';

/** Inicia la sesion y carga el proveedor de palabras */
$storage = new Storage('ahorcado');
$provider = new WordProvider(__DIR__ . '/resources/palabras.txt');

/** Recupera el estado actual del juego */
$word = $storage->get('word');
$state = $storage->get('state');

/** Crea un nuevo juego o restaura el existente */
if (!$word) {
    $word = $provider->randomWord();
    $game = new Game($word);
} else {
    $game = new Game($word, 6, $state);
}

/** Procesa la letra ingresada por el jugador */
if (isset($_POST['letra'])) {
    $game->guessLetter($_POST['letra']);
    $storage->set('state', $game->toState());
}

/** Guarda el estado actual del juego */
$storage->set('word', $word);

/** Muestra la interfaz del juego */
echo "<h1>Juego del Ahorcado</h1>";
echo Renderer::ascii($game->getAttemptsLeft());
echo "<p>Palabra: " . implode(' ', str_split($game->getMaskedWord())) . "</p>";
echo "<p>Intentos restantes: " . $game->getAttemptsLeft() . "</p>";
echo "<p>Letras usadas: " . implode(', ', $game->getUsedLetters()) . "</p>";

/** Muestra el resultado o continua el juego */
if ($game->isWon()) {
    echo "<p><strong>Felicidades, ganaste. La palabra era {$game->getWord()}.</strong></p>";
    echo '<a href="reset.php">Jugar de nuevo</a>';
} elseif ($game->isLost()) {
    echo "<p><strong>Perdiste. La palabra era {$game->getWord()}.</strong></p>";
    echo '<a href="reset.php">Jugar de nuevo</a>';
} else {
    echo '
    <form method="post">
        <label>Introduce una letra:</label>
        <input type="text" name="letra" maxlength="1" required>
        <button type="submit">Adivinar</button>
    </form>
    ';
}
