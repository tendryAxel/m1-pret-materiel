<?php

namespace Test;

define('TEST_FOLDER', __DIR__);
define('DB_FILE', ':memory:');
define('LOG_FILE', TEST_FOLDER . '/tmp/acces.log');
define('RACINE_APP', __DIR__ . '/../app');

require_once __DIR__ . "/../app/autoload.php";

use App\Core\Database;
use App\Models\Equipement;

$pdo = Database::connecter();
$pdo->exec(file_get_contents(__DIR__ . '/../schema.sql'));

$nb = $pdo->query('SELECT COUNT(*) FROM equipements')->fetchColumn(0);
echo "Base créée : $nb équipements\n";

function verifier(bool $condition, string $message): void
{
    echo "----------\n";
    printf("Le code s'attend à ce que: [ %s ]\n", $message);
    echo "-> résultat: ";
    if ($condition) {
        echo "OK";
    } else {
        echo "ÉCHEC";
    }
    echo "\n\n";
}

function verifier_non_null($result_operation, string $message): void
{
    verifier($result_operation !== null, "Ne soit pas null - ".$message);
}

function verifier_egal($resultat, $attendu, string $message): void
{
    verifier($resultat == $attendu, "Soit égal - ".$message);
}


verifier_egal(count(Equipement::tous()), 4, "Le nombre d'équipements par défaut et 4");

$equipement_1 = Equipement::trouver(1);
verifier_non_null($equipement_1, "La recherche de l'équipement avec l'ID 1");
verifier_egal($equipement_1["reference"], 'VP-001', "La reference entrer et stocker");
verifier_egal($equipement_1["designation"], 'Vidéoprojecteur', "La designation entrer et stocker");
verifier_egal($equipement_1["etat"], 'Disponible', "L'etat' entrer et stocker");

verifier_egal(count(Equipement::disponibles()), 2, "Le nombre d'équipements disponible par défaut et 2");
