<?php
namespace App\Models;

require RACINE_APP . '/autoload.php';

use App\Core\Database;

class Pret
{
    public static function trouver_par_equipement_id(int $equipement_id): array|false
    {
        $stmt = Database::connecter()->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
        $stmt->execute([$equipement_id]);
        return $stmt->fetchAll();
    }
}
