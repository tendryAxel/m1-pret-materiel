<?php
namespace App\Controllers;

use App\Core\Controller;

class AccueilController extends Controller {
    public static function index() {
        return self::vue(__DIR__ . "/../Views/accueil.php", [], "accueil");
    }
}