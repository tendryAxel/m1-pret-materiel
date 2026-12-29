<?php
namespace App\Controllers;

use App\Core\Controller;

class AccueilController extends Controller {
    public static function index() {
        return self::vue(RACINE_APP . "/Views/accueil.php", [], "accueil");
    }
}