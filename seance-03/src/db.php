<?php

require("config.php");

$pdo_instance = new PDO('sqlite:' . constant("DB_FILE"));

function connecter(): PDO
{
    global $pdo_instance;
    $pdo = $pdo_instance;
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_WARNING);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_BOTH);
    $pdo->exec('PRAGMA foreign_keys = ON');
    return $pdo;
}

?>