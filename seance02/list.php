<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
function getEtat(string $etat)
{
    if ($etat == "Disponible") {
        return '<span class="badge text-bg-info">' . $etat . '</span>';
    } else if ($etat == "Prêté") {
        return '<span class="badge text-bg-warning">' . $etat . '</span>';
    } else {
        return '<span class="badge text-bg-danger">' . $etat . '</span>';
    }
}
function rechercheDesignation(string $designation)
{
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ?');
    $stmt->execute(['%' . $designation . '%']);
    return $stmt->fetchAll();
}
$designation = "";
if (isset($_GET["q"])) {
    $designation = $_GET["q"];
    $equipements = rechercheDesignation($designation);
} else {
    $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchall();
}
?>


<?php
// dans list.php
$titre = 'Équipements';
$pageActive = 'list';
require __DIR__ . '/inc/header.php';
?>

<main class="d-flex flex-column mb-3, d-flex align-content-center flex-wrap row-gap-3">
    <h2>Équipements</h2>
    <div>
        <form action="list.php" method="get">
            <label for="recherche_designation">Désignation</label>
            <input type="text" name="q" id="recherche_designation">
            <input type="submit" value="Rechercher">
        </form>
    </div>
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>Référence</th>
                <th>Désignation</th>
                <th>État</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($equipements as $eq): ?>
                <tr>
                    <td><?= e($eq['reference']) ?></td>
                    <td><?= e($eq['designation']) ?></td>
                    <td><?php echo (getEtat($eq['etat'])) ?></td>
                    <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>

<?php
include("inc/footer.php");
?>