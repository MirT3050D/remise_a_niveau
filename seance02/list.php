<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchall();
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

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <?php
    // dans list.php
    $titre = 'Équipements';
    $pageActive = 'list';
    require __DIR__ . '/inc/header.php';
    ?>

    <main class="d-flex flex-column mb-3, d-flex align-content-center flex-wrap row-gap-3">
        <h2>Équipements</h2>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>