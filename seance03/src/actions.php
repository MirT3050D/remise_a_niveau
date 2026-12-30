<?php

function action_accueil(): void
{
    $pdo = connecter();
    $stats = $pdo->query(
        'SELECT etat, COUNT(*) AS nb FROM equipements GROUP BY etat'
    )->fetchAll();

    vue('accueil', [
        'stats' => $stats,
    ], 'Accueil');
}

function action_liste(): void
{
    $pdo = connecter();
    $recherche = trim($_GET['q'] ?? '');

    if ($recherche !== '') {
        $stmt = $pdo->prepare(
            'SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference'
        );
        $stmt->execute(['%' . $recherche . '%']);
        $equipements = $stmt->fetchAll();
    } else {
        $equipements = $pdo->query(
            'SELECT * FROM equipements ORDER BY reference'
        )->fetchAll();
    }

    vue('list', [
        'equipements' => $equipements,
        'recherche' => $recherche,
    ], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();

    $stmtEq = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmtEq->execute([$id]);
    $equipement = $stmtEq->fetch();

    if ($equipement === false) {
        erreur(404, 'Équipement introuvable.');
    }

    $stmtPrets = $pdo->prepare(
        'SELECT id AS pret_id, equipement_id, emprunteur, email, date_sortie, date_retour_prevue, date_retour_effective, remarques
         FROM prets
         WHERE equipement_id = ?
         ORDER BY date_sortie DESC, id DESC'
    );
    $stmtPrets->execute([$id]);
    $prets = $stmtPrets->fetchAll();

    vue('detail', [
        'equipement' => $equipement,
        'prets' => $prets,
    ], $equipement['reference'] . ' — ' . $equipement['designation']);
}

function action_formulaire(array $erreurs = [], ?array $valeurs = null): void
{
    $pdo = connecter();
    $equipements = $pdo->query(
        "SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
    )->fetchAll();

    if ($valeurs === null) {
        $valeurs = [
            'nom' => '',
            'email' => '',
            'equipement' => isset($_GET['equipement']) ? (string) (int) $_GET['equipement'] : '',
            'date_sortie' => '',
            'date_retour' => '',
            'remarques' => '',
        ];
    }

    vue('formulaire', [
        'equipements' => $equipements,
        'erreurs' => $erreurs,
        'valeurs' => $valeurs,
    ], 'Nouveau prêt');
}

function action_enregistrer(): void
{
    $pdo = connecter();

    $valeurs = [
        'nom' => trim($_POST['nom'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'equipement' => trim($_POST['equipement'] ?? ''),
        'date_sortie' => trim($_POST['date_sortie'] ?? ''),
        'date_retour' => trim($_POST['date_retour'] ?? ''),
        'remarques' => trim($_POST['remarques'] ?? ''),
    ];

    $erreurs = [];

    if ($valeurs['nom'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }

    if ($valeurs['email'] === '' || filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL) === false) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }

    $dateSortie = DateTimeImmutable::createFromFormat('!Y-m-d', $valeurs['date_sortie']);
    $dateRetour = DateTimeImmutable::createFromFormat('!Y-m-d', $valeurs['date_retour']);

    if (!$dateSortie || $dateSortie->format('Y-m-d') !== $valeurs['date_sortie']) {
        $erreurs[] = 'La date de sortie est obligatoire et doit être valide.';
    }
    if (!$dateRetour || $dateRetour->format('Y-m-d') !== $valeurs['date_retour']) {
        $erreurs[] = 'La date de retour prévue est obligatoire et doit être valide.';
    }
    if ($dateSortie && $dateRetour && $dateRetour < $dateSortie) {
        $erreurs[] = 'La date de retour prévue ne peut pas être antérieure à la date de sortie.';
    }

    $idEquipement = (int) $valeurs['equipement'];
    $stmtEq = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmtEq->execute([$idEquipement]);
    $equipement = $stmtEq->fetch();

    if ($equipement === false) {
        $erreurs[] = "L'équipement sélectionné n'existe pas.";
    } elseif ($equipement['etat'] !== 'Disponible') {
        $erreurs[] = "L'équipement « " . $equipement['designation'] . " » n'est pas disponible.";
    }

    if (!empty($erreurs)) {
        action_formulaire($erreurs, $valeurs);
        return;
    }

    $pdo->beginTransaction();
    try {
        $stmtInsert = $pdo->prepare(
            'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmtInsert->execute([
            $idEquipement,
            $valeurs['nom'],
            $valeurs['email'],
            $valeurs['date_sortie'],
            $valeurs['date_retour'],
            $valeurs['remarques'] !== '' ? $valeurs['remarques'] : null,
        ]);

        $stmtUpdate = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
        $stmtUpdate->execute([$idEquipement]);

        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }

    rediriger('/equipements/' . $idEquipement);
}

function action_retour(int $id): void
{
    $pdo = connecter();

    $stmtPret = $pdo->prepare('SELECT * FROM prets WHERE id = ?');
    $stmtPret->execute([$id]);
    $pret = $stmtPret->fetch();

    if ($pret === false) {
        erreur(404, 'Prêt introuvable.');
    }

    if ($pret['date_retour_effective'] !== null) {
        erreur(409, 'Ce prêt a déjà été retourné.');
    }

    $aujourdHui = (new DateTimeImmutable('now'))->format('Y-m-d');

    $pdo->beginTransaction();
    try {
        $stmtUpdatePret = $pdo->prepare(
            'UPDATE prets SET date_retour_effective = ? WHERE id = ?'
        );
        $stmtUpdatePret->execute([$aujourdHui, $id]);

        $stmtUpdateEq = $pdo->prepare(
            "UPDATE equipements SET etat = 'Disponible' WHERE id = ?"
        );
        $stmtUpdateEq->execute([(int) $pret['equipement_id']]);

        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }

    rediriger('/equipements/' . (int) $pret['equipement_id']);
}
