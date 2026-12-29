<?php
namespace App\Controllers;

use Flight;

class AccueilController
{
    public static function index()
    {
        return afficher(RACINE_APP . "/Views/accueil.php", [], "accueil");
    }
}