<?php
require_once 'Storage.php';

/** Reinicia el juego borrando la sesion */
$storage = new Storage('ahorcado');
$storage->reset();
header('Location: index.php');
exit;
