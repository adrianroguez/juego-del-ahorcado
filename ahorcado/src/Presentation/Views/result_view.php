<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>

<body>
    <h1>Resultado del Juego</h1>

    <?php if ($game->status() === 'won'): ?>
        <p><strong>🎉 ¡Felicidades, ganaste!</strong></p>
    <?php else: ?>
        <p><strong>💀 Perdiste. La palabra era: <?= $game->word() ?></strong></p>
    <?php endif; ?>

    <a href="index.php">Jugar de nuevo</a>
</body>

</html>