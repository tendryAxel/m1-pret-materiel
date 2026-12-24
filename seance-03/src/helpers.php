<?php
require("config.php");

function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat() {}
function url() {}
function vue(string $gabarit, array $donnees, string $titre) {
    extract($donnees);

    ob_start();
    require $gabarit;
    $contenu = ob_get_clean();
    include "../templates/layout.php";
}
function rediriger() {}
function erreur(int $code, string $message) {
    http_response_code($code);
    vue(
        __DIR__ . "/../templates/erreur.php",
        [
            "message" => $message,
            "code" => $code,
        ],
        "Erreur"
    );
    exit();
}
function ajouter_acces_log(string $date, string $méthode, string $chemin, int $code_reponse) {
    $txt = "Date: " . $date . " Method: " . $méthode . " Chemin: " . $chemin . " Code Reponse: " . $code_reponse . "\n";
    file_put_contents(constant("LOG_FILE"), $txt, FILE_APPEND);
}