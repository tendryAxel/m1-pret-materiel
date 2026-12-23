<?php
require_once "../src/helpers.php";
require_once "../src/db.php";

function action_accueil() {
    vue(__DIR__."/../templates/accueil.php", [], "accueil");
}
function action_liste() {
    $pdo = connecter();
    $equipements = [];

    if (array_key_exists('q', $_GET)) {
      $like_condition = '%'.urldecode($_GET['q']).'%';
      $statement = $pdo->prepare("SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference");
      $statement->execute([$like_condition]);
      $equipements = $statement->fetchAll();
    } else {
      $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
    }

    vue(__DIR__."/../templates/liste.php", ['equipements' => $equipements], "Liste de matériel");
}
function action_detail() {
    echo "action_detail";
}
function action_formulaire() {
    echo "action_formulaire";
}
function action_enregistrer() {
    echo "action_enregistrer";
}
function action_retour() {
    echo "action_retour";
}
