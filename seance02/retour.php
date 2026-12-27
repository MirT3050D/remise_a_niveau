<?php
require __DIR__ . '/inc/db.php';
function rendre_disponible(int $equipement)
{
    $pdo = connecter();
    $sql = 'UPDATE equipements SET etat = "Disponible" WHERE id = ?';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$equipement]);
    $stmt->fetchAll();
}
function rendre(int $pret, int $equipement)
{
    $pdo = connecter();
    $current_date = new DateTimeImmutable('now');
    $sql = 'UPDATE prets SET date_retour_effective = ? WHERE id = ?';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$current_date->format('Y-m-d H:i:s'), $pret,]);
    rendre_disponible($equipement);
    return $stmt->fetchAll();
}

function deletePret()
{
    $pdo = connecter();
    $sql = 'DELETE FROM prets';
    $retour = $pdo->query($sql)->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo ("<br> niditra <br>");
    $id_pret = (int) $_POST['pret'];
    $id_equipement = (int) $_POST['equipement'];
    echo ("<br> 1 <br>");
    try {
        $retour = rendre($id_pret, $id_equipement);
        echo ("<br> 2 <br>");
        header('Location: detail.php?id=' . $id_equipement);
    } catch (\Throwable $th) {
        echo ("Erroe" . $th->getMessage() . "");
    }

}

?>