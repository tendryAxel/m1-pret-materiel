<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Equipement;

class EquipementController extends Controller
{
    public static function liste()
    {
        $equipements = Equipement::tous(recherche: Request::get('q'));

        return self::vue(RACINE_APP . "/Views/liste.php", ['equipements' => $equipements], "Liste de matériel");
    }
}