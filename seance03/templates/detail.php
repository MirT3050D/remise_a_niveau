<?php
require __DIR__ . '/inc/db.php';
function getPret(int $id)
{
    $pdo = connecter();
    $stmt = $pdo->prepare('
    SELECT prets.*, prets.id AS pret_id,
           equipements.reference, equipements.designation, equipements.etat
    FROM prets
    JOIN equipements ON prets.equipement_id = equipements.id
    WHERE equipement_id = ?
    ORDER BY prets.date_sortie DESC
');
    $stmt->execute([$id]);
    return $stmt->fetchAll();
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
    var_dump($prets);
    ?>

    <?php
    // dans list.php
    $titre = 'Équipements';
    $pageActive = 'list';
    require __DIR__ . '/inc/header.php';
    ?>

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
                        <td><?= e($prets[$i]['emprunteur']) ?></td>
                        <td><?php echo ($prets[$i]["date_sortie"]); ?></td>
                        <td>
                            <img src="icons/arrow-right-short.svg" alt="1">
                        </td>
                        <td><?php echo ($prets[$i]["date_retour_prevue"]); ?></td>
                        <?php
                        if ($prets[$i]["date_retour_effective"] != null) {
                            ?>
                            <td class="text-success"><?php echo ($prets[$i]["date_retour_effective"]); ?></td>
                            <?php
                        } else {
                            ?>
                            <td>
                                <form action="retour.php" method="post">
                                    <input type="submit" value="Enregistrer le retour">
                                    <input type="hidden" name="pret" value="<?php echo ($prets[$i]['pret_id']) ?>">
                                    <input type="hidden" name="equipement" value="<?php echo ($prets[0]['equipement_id']) ?>">
                                </form>
                            </td>
                            <?php
                        }
                        ?>
                    </tr>
                    <?php
                }
                ?>
            </table>
        </div>

    </main>

    <?php
    include("inc/footer.php");
?>
<?php } ?>