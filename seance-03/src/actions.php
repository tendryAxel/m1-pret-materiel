<?php
require_once "../src/helpers.php";

function action_accueil() {
    vue(__DIR__."/../templates/accueil.php", "", "accueil");
}
function action_liste() {
    echo "action_liste";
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
