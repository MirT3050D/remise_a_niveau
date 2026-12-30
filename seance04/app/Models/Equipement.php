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

    public static function trous(string $recherche = '')
    {
        $retour = [];
        if (empty($recherche)) {
            $sql = "SELECT * FROM equipement ORDER BY reference";
            $stm = Database::connect()->query($sql);
            $retour = $stm->fetchAll();
        } else {
            $sql = "SELECT * FROM equipement WHERE designation LIKE % :recherche % ORDER BY reference ";
            $stm = Database::connect()->prepare($sql);
            $stm->execute([':recherche' => $recherche]);
            $retour = $stm->fetchAll();
        }
        return $retour;
    }
    public static function disponibles()
    {
        $retour = [];
        $sql = "SELECT * FROM equipement WHERE etat = :etat ";
        $stm = Database::connect()->prepare($sql);
        $stm->execute([':etat' => "Disponible"]);
        $retour = $stm->fetchAll();
        return $retour;
    }
    public static function estDisponibles(int $id): bool
    {
        $retour = -1;
        $sql = "SELECT * FROM equipement WHERE id = :id AND etat = :etat ";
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
