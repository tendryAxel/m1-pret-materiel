<?php
require_once "./config/config.php";
require __DIR__ . '/app/autoload.php';

use App\Core\Database;
use const Config\Config\DB_FILE;

if (!is_dir(dirname(DB_FILE))) {
    mkdir(dirname(DB_FILE), 0777, true);
}

$pdo = Database::connecter();
$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));

$nb = $pdo->query('SELECT COUNT(*) FROM equipements')->fetchColumn(0);
echo "Base créée : $nb équipements\n";
