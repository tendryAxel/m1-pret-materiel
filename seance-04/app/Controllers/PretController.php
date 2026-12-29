<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Pret;

class PretController extends Controller
{
    public static function retour($id)
    {
        $erreurs = Pret::rendre($id);
        if (count($erreurs) > 0) {
            return self::erreur($erreurs["code"], $erreurs["message"]);
        }
        return self::rediriger("/equipements");
    }
}