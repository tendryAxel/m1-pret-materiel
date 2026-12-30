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

function ajouter_acces_log(string $date, string $méthode, string $chemin, int $code_reponse)
{
    $txt = "Date: " . $date . " Method: " . $méthode . " Chemin: " . $chemin . " Code Reponse: " . $code_reponse . "\n";
    file_put_contents(constant("LOG_FILE"), $txt, FILE_APPEND);
}

const DATETIME_TO_DATETIME_LOCAL_FORMAT = "Y-m-d\TH:i";
const DATETIME_TO_DATE_FORMAT = "Y-m-d";

function afficher(string $gabarit, array $donnees, string $titre)
{
    ob_start();
    require $gabarit;
    $contenu = ob_get_clean();

    $donnees["contenu"] = $contenu;
    $donnees["titre"] = $titre;
    Flight::render(RACINE_APP . "/Views/layout.php", $donnees);
}

function erreur(int $code, string $message)
{
    Flight::response()->clear();
    Flight::response()->status($code);

    Flight::render("erreur", [
        'code' => $code,
        'message' => $message,
    ], 'content');

    Flight::render('layout', ['titre' => 'Error']);
    exit();
}
