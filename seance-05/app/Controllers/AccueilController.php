<?php
namespace App\Controllers;

class AccueilController
{
    public static function index()
    {
        return self::vue(RACINE_APP . "/Views/accueil.php", [], "accueil");
    }
}