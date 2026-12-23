<?php
require_once "../src/helpers.php";
require_once "../src/db.php";

function action_accueil()
{
    vue(__DIR__ . "/../templates/accueil.php", [], "accueil");
}
function action_liste()
{
    $pdo = connecter();
    $equipements = [];

    if (array_key_exists('q', $_GET)) {
        $like_condition = '%' . urldecode($_GET['q']) . '%';
        $statement = $pdo->prepare("SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference");
        $statement->execute([$like_condition]);
        $equipements = $statement->fetchAll();
    } else {
        $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
    }

    vue(__DIR__ . "/../templates/liste.php", ['equipements' => $equipements], "Liste de matériel");
}
function action_detail()
{
    echo "action_detail";
}
function action_formulaire()
{
    $pdo = connecter();

    $equipements = [];

    if (array_key_exists('QUERY_STRING', $_SERVER)) {
        $query_string = $_SERVER['QUERY_STRING'];
        parse_str($query_string, $query_params);
        if (array_key_exists('equipement', $query_params)) {
            $statement = $pdo->prepare('SELECT * FROM equipements WHERE etat = \'Disponible\' AND id = ?;');
            $statement->execute([$query_params['equipement']]);
            $equipements = $statement->fetchAll();
        }
    }

    if (count($equipements) == 0) {
        $equipements = $pdo->query('SELECT * FROM equipements WHERE etat = \'Disponible\';')->fetchAll();
    }

    vue(
        __DIR__ . "/../templates/formulaire.php",
        [
            "equipements" => $equipements
        ],
        "Prêt de matériel"
    );
}
function action_enregistrer()
{
    $pdo = connecter();

    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $equipement = htmlspecialchars($_POST['equipement']);
    $date_sortie = htmlspecialchars($_POST['date_sortie']);
    $date_retour = htmlspecialchars($_POST['date_retour']);
    $remarques = htmlspecialchars($_POST['remarques']);

    $exceptions = [];

    if ($name == '') {
        array_push($exceptions, 'Le nom doit être présent');
    }

    if (!str_contains($email, '@')) {
        array_push($exceptions, 'Le nom doit être présent');
    }

    $statement = $pdo->prepare('SELECT * FROM equipements WHERE id = ?;');
    $statement->execute([$equipement]);
    $fetched = $statement->fetch();
    if ($fetched === null) {
        array_push($exceptions, sprintf("equipement %s doesnt exist", $equipement));
    } else {
        $etat = $fetched["etat"];
        if ($etat != 'Disponible') {
            array_push($exceptions, sprintf("equipement %s is %s", $equipement, $etat));
        }
    }

    if ($date_sortie == '') {
        array_push($exceptions, 'La date_sortie doit être présente');
    }

    if ($date_retour == '') {
        array_push($exceptions, 'La date_retour doit être présente');
    }

    $date_sortie_obj = new DateTime($date_sortie);
    $date_retour_obj = new DateTime($date_retour);

    if ($date_retour_obj <= $date_sortie_obj) {
        array_push($exceptions, 'La date de retour doit être antérieur a la date de sortie');
    }

    if (count($exceptions) > 0) {
        print_r($exceptions);
    } else {
        $statement = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?);');
        $statement->execute([$equipement, $name, $email, $date_sortie, $date_retour, $remarques]);
        $statement = $pdo->prepare('UPDATE equipements SET etat = \'Prêté\' WHERE id = ?;');
        $statement->execute([$equipement]);

        header("Location: liste.php");
        exit();
    }
}
function action_retour()
{
    echo "action_retour";
}
