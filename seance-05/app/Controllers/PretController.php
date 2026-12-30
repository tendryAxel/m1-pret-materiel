<?php

namespace App\Controllers;

use App\Models\Pret;
use DateTime;
use Exception;
use Flight;

class PretController
{
    public static function retour(string $id)
    {
        $id = (int) $id;
        $erreurs = Pret::rendre($id);
        if (count($erreurs) > 0) {
            throw new Exception($erreurs["code"] . $erreurs["message"]);
        }
        return self::rediriger("/equipements");
    }

    public static function formulaire()
    {
        return self::_formulaire();
    }

    private static function _formulaire(
        ?array $exceptions = [],
        ?string $name = null,
        ?string $email = null,
        ?string $equipement = null,
        ?DateTime $date_sortie = null,
        ?DateTime $date_retour = null,
        ?string $remarques = null
    ) {
        $equipement_params = Flight::request()->data->equipement;

        if ($equipement_params !== null) {
            $equipement = $equipement_params;
        }

        $equipements = Pret::disponible($equipement);

        return afficher(
            RACINE_APP . "/Views/formulaire.php",
            [
                "equipements" => $equipements,
                "exceptions" => $exceptions,
                "remarques" => $remarques,
                "name" => $name,
                "email" => $email,
                "date_sortie" => $date_sortie?->format(DATETIME_TO_DATETIME_LOCAL_FORMAT),
                "date_retour" => $date_retour?->format(DATETIME_TO_DATE_FORMAT)
            ],
            "Prêt de matériel"
        );
    }

    public static function enregistrer()
    {
        $valeurs = [
            "name" => Flight::request()->data->name,
            "email" => Flight::request()->data->email,
            "equipement" => Flight::request()->data->equipement,
            "date_sortie" => new DateTime(Flight::request()->data->date_sortie),
            "date_retour" => new DateTime(Flight::request()->data->date_retour),
            "remarques" => Flight::request()->data->remarques,
        ];

        $exceptions = Pret::valider($valeurs);

        if (count($exceptions) > 0) {
            return self::_formulaire(
                exceptions: $exceptions,
                name: $valeurs["name"],
                email: $valeurs["email"],
                equipement: $valeurs["equipement"],
                date_sortie: $valeurs["date_sortie"],
                date_retour: $valeurs["date_retour"],
                remarques: $valeurs["remarques"],
            );
        }

        Pret::enregistrer($valeurs);
        self::rediriger("/equipements");
    }
}