<?php

namespace App\Core;

require RACINE_APP . '/autoload.php';

class Router {
    public array $routes;

    public function __construct(array $routes) {
        $this->routes = $routes;
    }

    public function repartir(Request $request): void
    {
        $chemin_connu = false;

        foreach ($this->routes as [$methode_route, $motif, [$controller, $action]]) {
            if (preg_match($motif, $request->chemin, $trouve) !== 1) {
                continue;
            }
            $chemin_connu = true;

            if ($methode_route !== $request->methode) {
                continue;
            }

            $text = $trouve[0];
            preg_match('/\d+/', $text, $value);
            $controller::$action(...$value);
            ajouter_acces_log(date('Y-m-d\TH:i:sP'), $request->methode, $request->chemin, 200);
            return;
        }

        if ($chemin_connu) {
            ajouter_acces_log(date('Y-m-d\TH:i:sP'), $request->methode, $request->chemin, 405);
            Controller::erreur(405, 'Méthode non autorisée pour cette adresse.');
        }
        ajouter_acces_log(date('Y-m-d\TH:i:sP'), $request->methode, $request->chemin, 404);
        Controller::erreur(404, 'Page introuvable.');
    }
}