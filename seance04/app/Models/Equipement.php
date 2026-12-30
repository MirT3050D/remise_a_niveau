<?php
namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connect()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(string $recherche = '')
    {
        $retour = [];
        if (empty($recherche)) {
            $sql = "SELECT * FROM equipements ORDER BY reference";
            $stm = Database::connect()->query($sql);
            $retour = $stm->fetchAll();
        } else {
            $sql = "SELECT * FROM equipements WHERE designation LIKE % :recherche % ORDER BY reference ";
            $stm = Database::connect()->prepare($sql);
            $stm->execute([':recherche' => $recherche]);
            $retour = $stm->fetchAll();
        }
        return $retour;
    }
    public static function disponibles()
    {
        $retour = [];
        $sql = "SELECT * FROM equipements WHERE etat = :etat ";
        $stm = Database::connect()->prepare($sql);
        $stm->execute([':etat' => "Disponible"]);
        $retour = $stm->fetchAll();
        return $retour;
    }
    public static function estDisponibles(int $id): bool
    {
        $retour = -1;
        $sql = "SELECT * FROM equipements WHERE id = :id AND etat = :etat ";
        $stm = Database::connect()->prepare($sql);
        $stm->execute([':etat' => "Disponible", ":id" => $id]);
        $retour = $stm->rowCount();
        if ($retour > 0) {
            return true;
        }
        return false;
    }

    public static function decompte()
    {
        $retour = [];
        $sql = "SELECT etat, count(id) FROM équipements GROUP BY etat";
        $stm = Database::connect()->query($sql);
        $retour = $stm->fetchAll();
        return $retour;
    }


}
