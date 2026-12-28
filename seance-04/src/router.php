<?php
require_once "helpers.php";

function repartir(string $methode, string $chemin, array $routes): void
{
    $chemin_connu = false;

    foreach ($routes as [$methode_route, $motif, $action]) {
        if (preg_match($motif, $chemin, $trouve) !== 1) {
            continue;
        }
        $chemin_connu = true;

        if ($methode_route !== $methode) {
            continue;
        }

        $text = $trouve[0];
        preg_match('/\d+/', $text, $value);
        $action(...$value);
        ajouter_acces_log(date('Y-m-d\TH:i:sP'), $methode, $chemin, 200);
        return;
    }

    if ($chemin_connu) {
        ajouter_acces_log(date('Y-m-d\TH:i:sP'), $methode, $chemin, 405);
        erreur(405, 'Méthode non autorisée pour cette adresse.');
    }
    ajouter_acces_log(date('Y-m-d\TH:i:sP'), $methode, $chemin, 404);
    erreur(404, 'Page introuvable.');
}
