<?php
namespace App\Models;

require RACINE_APP . '/autoload.php';

use App\Core\Database;
use DateTime;

class Pret
{
    public const int MAXIMUM_PRET_DURATION = 14;

    public static function deEquipement(int $equipement_id): array
    {
        $stmt = Database::connecter()->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
        $stmt->execute([$equipement_id]);
        $result = $stmt->fetchAll();
        if (!$result) {
            return [];
        }
        return $result;
    }

    public static function rendre(int $equipement_id): array
    {
        $pret = Equipement::trouver($equipement_id);
        if (!$pret) {
            return ['code' => 404, 'message' => "Not found id: " . $equipement_id];
        }

        if ($pret['etat'] != "Prêté") {
            return ['code' => 400, 'message' => "Equipement id: " . $equipement_id . " non Prêté"];
        }

        $statement = Database::connecter()->prepare('UPDATE equipements SET etat = \'Disponible\' WHERE id = ?;');
        $statement->execute([$equipement_id]);
        $statement = Database::connecter()->prepare('UPDATE prets SET date_retour_effective = date(\'now\') WHERE equipement_id = ?;');
        $statement->execute([$equipement_id]);
        return [];
    }

    public static function valider(array $valeurs): array
    {
        $name = $valeurs["name"];
        $email = $valeurs["email"];
        $equipement = $valeurs["equipement"];
        $date_sortie = $valeurs["date_sortie"];
        $date_retour = $valeurs["date_retour"];

        $exceptions = [];

        if ($name == '' && $name == false) {
            array_push($exceptions, 'Le nom doit être présent');
        }

        if (!str_contains($email, '@')) {
            array_push($exceptions, "L'email doit être valide");
        }

        $fetched = Equipement::trouver($equipement);
        if ($fetched === null || $fetched == false) {
            array_push($exceptions, sprintf("equipement %s doesnt exist", $equipement));
        } else {
            $etat = $fetched["etat"];
            if ($etat != 'Disponible') {
                array_push($exceptions, sprintf("equipement %s est %s", $equipement, $etat));
            }
        }

        if ($date_sortie == '') {
            array_push($exceptions, 'La date_sortie doit être présente');
        }

        if ($date_retour == '') {
            array_push($exceptions, 'La date_retour doit être présente');
        }

        if ($date_sortie instanceof DateTime && $date_retour instanceof DateTime) {
            if ($date_retour <= $date_sortie) {
                array_push($exceptions, 'La date de retour doit être antérieur a la date de sortie');
            }

            $jours_diff = $date_sortie->diff($date_retour)->days;
            if ($jours_diff > self::MAXIMUM_PRET_DURATION) {
                array_push($exceptions, 'Un prêt ne peut pas dépasser 14 jours, celui-ci fait ' . $jours_diff);
            }
        }

        return $exceptions;
    }
    public static function enregistrer($valeurs)
    {
        $statement = Database::connecter()->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?);');
        $statement->execute([
            $valeurs["equipement"],
            $valeurs["name"],
            $valeurs["email"],
            $valeurs["date_sortie"]->format(DATETIME_TO_DATETIME_LOCAL_FORMAT),
            $valeurs["date_retour"]->format(DATETIME_TO_DATETIME_LOCAL_FORMAT),
            $valeurs["remarques"] ?? null
        ]);
        $statement = Database::connecter()->prepare('UPDATE equipements SET etat = \'Prêté\' WHERE id = ?;');
        $statement->execute([$valeurs["equipement"]]);

    }

    public static function disponible(?int $equipement_id)
    {
        if ($equipement_id === null) {
            return Database::connecter()->query('SELECT * FROM equipements WHERE etat = \'Disponible\';')->fetchAll();
        }
        $stmt = Database::connecter()->prepare('SELECT * FROM equipements WHERE etat = \'Disponible\' AND id = ?');
        $stmt->execute([$equipement_id]);
        return $stmt->fetchAll();
    }
}
