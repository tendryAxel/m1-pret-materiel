<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Models\Pret;
use DateTime;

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
        $equipement_params = Request::query_params('equipement');

        if ($equipement_params !== null) {
            $statement = Database::connecter()->prepare('SELECT * FROM equipements WHERE etat = \'Disponible\' AND id = ?;');
            $statement->execute([$equipement_params]);
            $equipements = $statement->fetchAll();
        } else {
            $equipements = Database::connecter()->query('SELECT * FROM equipements WHERE etat = \'Disponible\';')->fetchAll();
        }

        return self::vue(
            RACINE_APP . "/Views/formulaire.php",
            [
                "equipements" => $equipements,
                "exceptions" => $exceptions,
                "remarques" => $remarques,
                "name" => $name,
                "email" => $email,
                "equipement" => $equipement,
                "date_sortie" => $date_sortie?->format(DATETIME_TO_DATETIME_LOCAL_FORMAT),
                "date_retour" => $date_retour?->format(DATETIME_TO_DATE_FORMAT)
            ],
            "Prêt de matériel"
        );
    }

    public static function enregistrer()
    {
        $valeurs = [
            "name" => Request::post('name'),
            "email" => Request::post('email'),
            "equipement" => Request::post('equipement'),
            "date_sortie" => new DateTime(Request::post('date_sortie')),
            "date_retour" => new DateTime(Request::post('date_retour')),
            "remarques" => Request::post('remarques'),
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