<?php
namespace App\Models;

require __DIR__ . '/../../app/autoload.php';

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
    $stmt = Database::connecter()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }
    public static function tous(string $recherche = ''): array|false
    {
        if ($recherche == '') {
            $stmt = Database::connecter()->query('SELECT * FROM equipements');
        } else {
            $stmt = Database::connecter()->prepare('SELECT * FROM equipements WHERE reference LIKE :recherche OR designation LIKE :reference');
            $stmt->execute([':recherche' => "%".$recherche."%"]);
        }
        return $stmt->fetchAll();
    }
    public static function disponibles(): array|false
    {
        $stmt = Database::connecter()->prepare('SELECT * FROM equipements WHERE etat = :etat');
        $stmt->execute([':etat' => 'Disponible']);
        return $stmt->fetchAll();
    }
    public static function estDisponible(int $id): bool
    {
        $equipement = Equipement::trouver($id);
        return $equipement[0]["etat"] == "Disponible";
    }
    public static function decompte(): array|false
    {
        $stmt = Database::connecter()->query('SELECT etat, COUNT(*) as count FROM equipements GROUP BY etat');
        return $stmt->fetchAll();
    }
}
