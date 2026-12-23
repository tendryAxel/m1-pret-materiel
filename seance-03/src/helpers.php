<?php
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