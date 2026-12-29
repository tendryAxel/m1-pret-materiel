<?php
namespace App\Models;

require RACINE_APP . '/autoload.php';

use App\Core\Database;

class Pret
{
    private static function trouver(int $id): array|false {
        $stmt = Database::connecter()->prepare('SELECT * FROM prets WHERE id = ?');
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ? $result : false;
    }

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

    public static function rendre(int $id): array
    {
        $pret = Equipement::trouver($id);
        if (!$pret) {
            return ['code' => 404, 'message' => "Not found id: ".$id];
        }

        if ($pret['etat'] != "Prêté") {
            return ['code' => 400, 'message' => "Equipement id: ".$id . " non Prêté"];
        }

        $statement = Database::connecter()->prepare('UPDATE equipements SET etat = \'Disponible\' WHERE id = ?;');
        $statement->execute([$id]);
        $statement = Database::connecter()->prepare('UPDATE prets SET date_retour_effective = date(\'now\') WHERE equipement_id = ?;');
        $statement->execute([$id]);
        return [];
    }

    public static function valider($valeurs): array
    {
    }
    public static function enregistrer($valeurs)
    {
    }
}
