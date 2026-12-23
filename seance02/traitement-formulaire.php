<?php
require __DIR__ . '/inc/db.php';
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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: formulaire.php');
} else {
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