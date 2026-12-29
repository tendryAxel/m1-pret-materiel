<?php

namespace App\Core;

const TEST_FOLDER = __DIR__;
const DB_FILE = TEST_FOLDER . "/tmp/pret.sqlite";
const LOG_FILE = TEST_FOLDER . "/tmp/acces.log";
const RACINE_APP = __DIR__ . "/../app";

namespace Test;
use const App\Core\DB_FILE;

require_once __DIR__ . "/../app/autoload.php";

use App\Core\Database;

if (!is_dir(dirname(DB_FILE))) {
    mkdir(dirname(DB_FILE), 0777, true);
}

$pdo = Database::connecter();
$pdo->exec(file_get_contents(__DIR__ . '/../schema.sql'));

$nb = $pdo->query('SELECT COUNT(*) FROM equipements')->fetchColumn(0);
echo "Base créée : $nb équipements\n";

function verifier(bool $condition, string $message): void
{
    echo "----------\n";
    printf("Le code s'attend à ce que: [%s]\n", $message);
    echo "-> résultat: ";
    if ($condition) {
        echo "OK";
    } else {
        echo "ÉCHEC";
    }
    echo "\n\n";
}
