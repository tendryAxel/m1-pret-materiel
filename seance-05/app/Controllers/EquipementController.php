<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController extends Controller
{
    public static function liste()
    {
        $recherche = trim((string) (Flight::request()->query->q ?? ''));
        $equipements = Equipement::tous(recherche: $recherche);

        return self::vue(RACINE_APP . "/Views/liste.php", ['equipements' => $equipements, 'q' => $recherche], "Liste de matériel");
    }

    public static function jsonList(){
        $recherche = trim((string) (Flight::request()->query->q ?? ''));
        $equipements = Equipement::tous(recherche: $recherche);
        
        return self::json($equipements);
    }

    public static function detail(string $id)
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);

        if ($equipement === false) {
            self::erreur(404, "Equipement avec id ". $id ." Notfound");
        }

        $reference = $equipement['reference'];
        $designation = $equipement['designation'];
        $etat = $equipement['etat'];

        $prets = Pret::deEquipement($id);

        self::vue(
            RACINE_APP . "/Views/detail.php",
            [
                'prets' => $prets,
                'reference' => $reference,
                'designation' => $designation,
                'etat' => $etat,
                'id' => $id,
            ],
            "Details de matériel"
        );
    }
}