<?php

namespace Test;

use App\Models\Pret;
use DateTime;
require __DIR__ . "/../app/helpers.php";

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

$exitCode = 0;

function verifier(bool $condition, string $message): void
{
    global $exitCode;
    echo "----------\n";
    printf("Le code s'attend à ce que: [ %s ]\n", $message);
    echo "-> résultat: ";
    if ($condition) {
        echo "OK";
    } else {
        echo "ÉCHEC";
        $exitCode = 1;
    }
    echo "\n\n";
}

function verifier_non_null($result_operation, string $message): void
{
    verifier($result_operation !== null, "Ne soit pas null - " . $message);
}

function verifier_egal($resultat, $attendu, string $message): void
{
    verifier($resultat == $attendu, "Soit égal - " . $message);
}

// Equipement::tous
verifier_egal(count(Equipement::tous()), 4, "Le nombre d'équipements par défaut et 4");

// Equipement::trouver
$equipement_1 = Equipement::trouver(1);
verifier_non_null($equipement_1, "La recherche de l'équipement avec l'ID 1");
verifier_egal($equipement_1["reference"], 'VP-001', "La reference entrer et stocker");
verifier_egal($equipement_1["designation"], 'Vidéoprojecteur', "La designation entrer et stocker");
verifier_egal($equipement_1["etat"], 'Disponible', "L'etat' entrer et stocker");

// Equipement::disponibles
verifier_egal(count(Equipement::disponibles()), 2, "Le nombre d'équipements disponible par défaut et 2");

// Pret::valider
$succes = Pret::valider([
    "name" => "Rakoto",
    "email" => "rakoto@example.com",
    "equipement" => 1,
    "date_sortie" => new DateTime("2026-12-01"),
    "date_retour" => new DateTime("2026-12-10"),

]);
verifier_non_null($succes, "Prêt valide");
verifier_egal(count($succes), 0, "Prêt valide : aucune erreur");

$email_invalide = Pret::valider([
    "name" => "Rakoto",
    "email" => "rakoto.example.com",
    "equipement" => 1,
    "date_sortie" => new DateTime("2026-12-01"),
    "date_retour" => new DateTime("2026-12-10"),
]);
verifier_egal(count($email_invalide), 1, "Email sans @ : une seule erreur");
verifier(in_array("L'email doit être valide", $email_invalide), "Email sans @ : bon message");

$pret_plus_de_14_jours = Pret::valider([
    "name" => "Rakoto",
    "email" => "rakoto@example.com",
    "equipement" => 1,
    "date_sortie" => new DateTime("2026-12-01"),
    "date_retour" => new DateTime("2026-12-20"),
]);
verifier_egal(count($pret_plus_de_14_jours), 1, "Durée de prêt trop longue");
verifier(in_array("Un prêt ne peut pas dépasser 14 jours, celui-ci fait 19", $pret_plus_de_14_jours), "Durée de prêt trop longue : bon message");

$equipement_prete = Pret::valider([
    "name" => "Rakoto",
    "email" => "rakoto@example.com",
    "equipement" => 2,
    "date_sortie" => new DateTime("2026-12-01"),
    "date_retour" => new DateTime("2026-12-10"),
]);
verifier_egal(count($equipement_prete), 1, "Equipement déjà prêté : une seule erreur");
verifier(in_array('equipement 2 est Prêté', $equipement_prete), "Equipement déjà prêté : bon message");

// Pret::enregistrer
$id = 1;
$equipement_1_avant_enregistrer = Equipement::trouver($id);
verifier_non_null($equipement_1_avant_enregistrer, "La recherche de l'équipement avec l'ID 1");
verifier_egal($equipement_1_avant_enregistrer["etat"], 'Disponible', "L'etat soit Disponible");
Pret::enregistrer([
    "name" => "Rakoto",
    "email" => "rakoto@example.com",
    "equipement" => $id,
    "date_sortie" => new DateTime("2026-12-01"),
    "date_retour" => new DateTime("2026-12-10"),
]);
$equipement_1_apres_enregistrer = Equipement::trouver($id);
verifier_non_null($equipement_1_apres_enregistrer, "La recherche de l'équipement avec l'ID 1");
verifier_egal($equipement_1_apres_enregistrer["etat"], 'Prêté', "L'etat soit Prêté");

// Pret::rendre
$id = 1;
$equipement_1_avant_rendre = Equipement::trouver($id);
verifier_non_null($equipement_1_avant_rendre, "La recherche de l'équipement avec l'ID 1");
verifier_egal($equipement_1_avant_rendre["etat"], 'Prêté', "L'etat soit Prêté");
$erreurs = Pret::rendre($id);
verifier_egal(count($erreurs), 0, "Pas d'erreurs");
$equipement_1_apres_rendre = Equipement::trouver($id);
verifier_non_null($equipement_1_apres_rendre, "La recherche de l'équipement avec l'ID 1");
verifier_egal($equipement_1_apres_rendre["etat"], 'Disponible', "L'etat soit Disponible");

exit($exitCode);
