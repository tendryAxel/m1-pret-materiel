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
function action_detail(int $id)
{
    $pdo = connecter();

    $statement = $pdo->prepare('SELECT * FROM equipements WHERE id = ?;');
    $statement->execute([$id]);
    $row = $statement->fetch();

    if ($row === false) {
        erreur(404, "Equipement avec id ". $id ." Notfound");
    }

    $reference = $row['reference'];
    $designation = $row['designation'];
    $etat = $row['etat'];

    $statement = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ?; ORDER BY date_sortie DESC');
    $statement->execute([$id]);
    $prets = $statement->fetchAll();

    vue(
        __DIR__ . "/../templates/detail.php",
        [
            'prets' => $prets,
            'reference' => $reference,
            'designation' => $designation,
            'etat' => $etat,
            'id' => $id,
        ],
        "Details de matériel"
    );

}
function action_formulaire()
{
    _formulaire();
}
function _formulaire(
    ?array $exceptions = [],
    ?string $name = null,
    ?string $email = null,
    ?string $equipement = null,
    ?string $date_sortie = null,
    ?string $date_retour = null,
    ?string $remarques = null
) {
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
            "equipements" => $equipements,
            "exceptions" => $exceptions,
            "remarques" => $remarques,
            "name" => $name,
            "email" => $email,
            "equipement" => $equipement,
            "date_sortie" => $date_sortie,
            "date_retour" => $date_retour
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
        _formulaire(
            exceptions: $exceptions,
            name: $name,
            email: $email,
            equipement: $equipement,
            date_sortie: $date_sortie,
            date_retour: $date_retour,
            remarques: $remarques
        );
    } else {
        $statement = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?);');
        $statement->execute([$equipement, $name, $email, $date_sortie, $date_retour, $remarques]);
        $statement = $pdo->prepare('UPDATE equipements SET etat = \'Prêté\' WHERE id = ?;');
        $statement->execute([$equipement]);

        header("Location: /equipements");
        exit();
    }
}
function action_retour(int $id)
{
    $pdo = connecter();

    $statement = $pdo->prepare('SELECT * FROM equipements WHERE id = ?;');
    $statement->execute([$id]);
    $fetched = $statement->fetch();

    if ($fetched['etat'] != "Prêté") {
        erreur(400, "Equipement non Prêté");
    }

    $statement = $pdo->prepare('UPDATE equipements SET etat = \'Disponible\' WHERE id = ?;');
    $statement->execute([$id]);
    $statement = $pdo->prepare('UPDATE prets SET date_retour_effective = date(\'now\') WHERE equipement_id = ?;');
    $statement->execute([$id]);
    
    header("Location: /equipements");
    exit();
}
