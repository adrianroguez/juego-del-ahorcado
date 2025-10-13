<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Ahorcado en PHP</title>
</head>

<body>
    <h1>Juego del Ahorcado</h1>

    <p>Palabra: <?= implode(' ', str_split($game->maskedWord())) ?></p>
    <p>Intentos restantes: <?= $game->remainingAttempts() ?></p>
    <p>Letras usadas: <?= implode(', ', $game->usedLetters()) ?></p>

    <form method="post">
        <label>Introduce una letra:</label>
        <input type="text" name="letra" maxlength="1" required>
        <button type="submit">Adivinar</button>
    </form>

</body>

</html>