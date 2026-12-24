<?php
require __DIR__ . '/inc/db.php';
function getAllEquipement()
{
    $pdo = connecter();
    $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchall();
    return $equipements;
}
$equipement = getAllEquipement();
$id_equippement = -1;
if (isset($_GET['id_equipement'])) {
    $id_equippement = (int) $_GET['id_equipement'];
}

function getEquipement(string $id)
{
    $pdo = connecter();
    echo ("<br>" . 'SELECT * FROM equipements WHERE id =' . $id . ')' . "<br>");
    $equipement = $pdo->query('SELECT * FROM equipements WHERE id =' . $id)->fetchall();
    return $equipement;
}

function checkDisponible(array $equipement)
{
    echo ("<br>" . $equipement["etat"] . "<br>");
    if ($equipement['etat'] != 'Disponible') {
        echo ('<br>' . "non disponible" . '<br>');
        return false;
    }
    return true;
}
function getAllPret(PDO $pdo)
{
    $prets = $pdo->query('SELECT * FROM prets')->fetchall();
    echo ('<br>');
    // var_dump($prets);
    echo ('<br>');
}
function updateEquipement(PDO $pdo, int $id_equipement)
{
    $pdo = connecter();
    echo ("<br>" . 'UPDATE equipement SET etat = "Prêté" WHERE id =' . $id_equipement);
    $pret = $pdo->query('UPDATE equipements SET etat = "Prêté" WHERE id =' . $id_equipement)->fetch();
    echo ('<br>');
    // var_dump($pret);
    echo ('<br>');
}

// function updateEquipementAll()
// {
//     $pdo = connecter();
//     $pret = $pdo->query('UPDATE equipements SET etat = "Disponible"')->fetch();
//     echo ('<br>');
//     // var_dump($pret);
//     echo ('<br>');
// }

// updateEquipementAll();

function savePret(int $id_equippement, string $nom, string $email, DateTimeImmutable $date_emprun, DateTimeImmutable $date_retour, string $remarque)
{
    try {
        $pdo = connecter();
        // echo ("INSERT INTO prets VALUES(" . $id_equippement . ",'" . $nom . "','" . $email . "','" . ($date_emprun->format('d/m/Y')) . "','" . ($date_retour->format('d/m/Y')) . "','" . $remarque . "')");
        $date_emprun_string = $date_emprun->format('d/m/Y');
        $date_retour_string = $date_retour->format('d/m/Y');
        $pret = $pdo->query("INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES(" . $id_equippement . ",'" . $nom . "','" . $email . "','" . $date_emprun_string . "','" . $date_retour_string . "','" . $remarque . "')")->fetch();
        // var_dump($pret);
        updateEquipement($pdo, $id_equippement);
        getAllPret($pdo);
    } catch (\Throwable $th) {
        echo ("" . $th->getMessage() . "");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $error = '';
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $check_email = filter_var(trim($email ?? ''), FILTER_VALIDATE_EMAIL);
    $equipement = getEquipement($_POST['equipement']);
    $date_emprun = DateTimeImmutable::createFromFormat('!Y-m-d', $_POST['date_sortie']);
    $date_retour = DateTimeImmutable::createFromFormat('!Y-m-d', $_POST['date_retour']);
    $remarque = $_POST['remarques'];

    if ($nom === '') {
        $error = $error . 'nom obligatoire, ne peux pas être' . $nom;
    }
    if ($nom === '' || $email === false) {
        $error = $error . 'email ' . $email . ' non valide';
    }
    if ($date_emprun >= $date_retour) {
        $error = $error . "la date de retour " . $date_retour->format('d/m/Y') . " doit être ultérieurement à la date d'emprunt " . $date_emprun->format('d/m/Y');
    }
    if (!checkDisponible($equipement[0])) {
        echo ('<br>');
        // var_dump($equipement);
        echo ('<br>');
        $error = $error . "<br> Equipement " . $equipement[0]['designation'] . " indisponible";
    }

    if ($error != "") {
        header('Location: formulaire.php?error=' . $error);
    } else {
        savePret((int) $_POST['equipement'], $nom, $email, $date_emprun, $date_retour, $remarque);
        header('Location: formulaire.php?success=' . $success = "Prêt effectué avec sucess");
    }

}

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

<body class="">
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
                            <a class="nav-link" href="list.php">Équipements</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau
                                prêt</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="">
        <div>
            <?php
            if (isset($_GET['error'])) {
                ?>
                <p class="text  -danger">
                    <?php echo ($_GET['error']); ?>
                </p>
            <?php } elseif (isset($_GET['success'])) {
                ?>
                <p class="text-success">
                    <?php echo ($_GET['success']); ?>
                </p>
            <?php } ?>
        </div>
        <h2>Nouveau prêt</h2>
        <form action="formulaire.php" method="post" class="">
            <div class="d-flex flex-column row-gap-3 align-items-center float">
                <div class="col-6 d-flex flex-row">
                    <label class="col-sm-3 col-form-label" for="emprunteur">Nom de l'emprunteur</label>
                    <div class="col-10">
                        <input class="form-control" type="text" id="emprunteur" name="nom" required>
                    </div>
                </div>
                <div class="col-6 d-flex flex-row">
                    <label class="col-sm-3 col-form-label" for="email">E-mail</label>
                    <div class="col-10">
                        <input class="form-control" type="email" id="email" name="email" required>
                    </div>
                </div>
                <div class="col-6 d-flex flex-row">
                    <label class="col-sm-3 col-form-label" for="equipement">Équipement</label>
                    <div class="col-10">
                        <select class="form-select form-select-mb mb-3" id="equipement" name="equipement">
                            <?php
                            for ($i = 0; $i < count($equipement); $i++) { ?>
                                <option <?php if ($id_equippement != -1 && $id_equippement - 1 == $i) {
                                    echo ('selected');
                                } ?> value=<?php echo ($equipement[$i]['id']); ?>>
                                    <?php echo ($equipement[$i]['designation']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="col-6 d-flex flex-row justify-content-between">
                    <div class="col-6 d-flex flex-row justify-content-between">
                        <label class="col-sm-4 col-form-label" for="date_sortie">Date de sortie</label>
                        <div class="col-6">
                            <input class="form-control" type="date" id="date_sortie" name="date_sortie" required>
                        </div>
                    </div>
                    <div class="col-1">

                    </div>
                    <div class="col-6 d-flex flex-row justify-content-between">

                        <label class="col-sm-4 col-form-label" for="date_retour">Retour prévu</label>
                        <div class="col-6">
                            <input class="form-control" type="date" id="date_retour" name="date_retour" required>
                        </div>
                    </div>
                </div>
                <div class="col-6 d-flex flex-row">
                    <label class="col-sm-3 col-form-label" for="remarques">Remarques</label>
                    <div class="col-10">
                        <textarea class="form-control" id="remarques" name="remarques" rows="3"></textarea>
                    </div>
                </div>
                <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>

            </div>
        </form>
    </main>

    <footer class="blockquote-footer d-flex justify-content-center position-absolute top-100 start-50 translate-middle">
        <p>© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>