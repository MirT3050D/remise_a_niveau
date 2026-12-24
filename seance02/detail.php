<?php
require __DIR__ . '/inc/db.php';
function getPret(int $id)
{
    $pdo = connecter();
    $sql = 'SELECT * FROM prets JOIN equipements ON prets.equipement_id = equipements.id WHERE equipement_id = ' . $id . ' ORDER BY prets.date_sortie DESC';
    // echo ("<br>" . $sql . "<br>");
    $pret = $pdo->query($sql)->fetchall();
    // var_dump($pret);
    return $pret;
}

function checkIentifiant(int $id)
{
    $pdo = connecter();
    $sql = 'SELECT count(*) c FROM equipements WHERE id = ' . $id;
    // echo ("<br>" . $sql . "<br>");
    $retour = $pdo->query($sql)->fetchall();
    if ((int) $retour[0]["c"] > 0) {
        return true;
    }
    return false;
}
$id = $_GET["id"];
if (!checkIentifiant((int) $id)) {
    http_response_code(404);
} else {
    $prets = getPret($id);
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Équipements | Prêt de matériel</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="css/style.css" rel="stylesheet">
    </head>

    <body>
        <header>
            <nav class="navbar navbar-expand-lg bg-body-tertiary">
                <div class="container-fluid bg-light bg-gradient text-dark">
                    <a href="index.php" class="navbar-brand">Prêt de matériel</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link" href="index.php">Accueil</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="list.php">Équipements</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </header>

        <main class="d-flex flex-column mb-3, d-flex align-content-center justify-content-center flex-wrap row-gap-3">
            <div>
                <span>
                    <img src="icons/arrow-left.svg" alt="1">
                </span>
                <a href="list.php">retour à la liste</a>
            </div>
            <div class="border col-3 border-black d-flex flex-column align-items-start justify-content-center">
                <div class=" d-flex justify-content-start col-7 column-gap-3">
                    <div class="col-5">
                        <h4>
                            <?php
                            echo $prets[0]["reference"];
                            ?>
                        </h4>
                    </div>
                    <div class="mb-3">
                        <h4>
                            <?php
                            echo $prets[0]["designation"];
                            ?>
                        </h4>
                    </div>
                    <div class="mb-3">
                        <span class="
                    <?php
                    if ($prets[0]["etat"] == "Prêté") {
                        echo ("badge text-bg-warning");
                    } else {
                        echo ("badge text-bg-primary");
                    }
                    ?> align-self-center">
                            <?php
                            echo $prets[0]["etat"];
                            ?>
                        </span>
                    </div>
                </div>
                <div class="d-flex justify-content-start col-7 column-gap-3">
                    <p class="">
                        Salle B12
                    </p>
                    <p class="">
                        acheté en 2023
                    </p>
                </div>
                <div class="align-self-center d-grid gap-2 col-6 mx-auto">
                    <?php
                    if ($prets[0]['etat'] == "Disponible") {
                        ?>
                        <button class="btn btn-info">
                            <a class="link-dark fs-3" href="formulaire.php?id_equipement=<?php echo ($id); ?>">Emprunter</a>
                        </button>
                        <?php
                    }
                    ?>
                </div>
            </div>
            <div>
                <h2> Historique des prêts </h2>
                <table class="table">
                    <?php
                    for ($i = 0; $i < count($prets); $i++) {
                        ?>
                        <tr>
                            <td><?php echo ($prets[$i]["emprunteur"]); ?></td>
                            <td><?php echo ($prets[$i]["date_sortie"]); ?></td>
                            <td>
                                <img src="icons/arrow-right-short.svg" alt="1">
                            </td>
                            <td><?php echo ($prets[$i]["date_retour_prevue"]); ?></td>
                            <td class="text-sucess"><?php echo ($prets[$i]["date_retour_effective"]); ?></td>
                        </tr>
                        <?php
                    }
                    ?>
                </table>
            </div>

        </main>

        <footer class="blockquote-footer d-flex justify-content-center align-self-end">
            <p class="text-dark">© 2026 ITUniversity</p>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>

    </html>
<?php } ?>