<?php
namespace App\Core;

class Controller
{
    protected static function vue(string $gabarit, array $donnees, string $titre)
    {
        extract($donnees);

        ob_start();
        require $gabarit;
        $contenu = ob_get_clean();
        include __DIR__ . "/../Views/layout.php";
    }
}
