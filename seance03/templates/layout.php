<?php
$cheminActif = chemin_courant();
$nomApp = defined('NOM_APPLICATION') ? NOM_APPLICATION : 'Prêt de matériel';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre !== '' ? $titre . ' | ' . $nomApp : $nomApp) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg bg-light border-bottom">
            <div class="container">
                <a href="<?= url('/') ?>" class="navbar-brand"><?= e($nomApp) ?></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link <?= $cheminActif === '/' ? 'active' : '' ?>" href="<?= url('/') ?>">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= str_starts_with($cheminActif, '/equipements') ? 'active' : '' ?>" href="<?= url('/equipements') ?>">Équipements</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $cheminActif === '/prets/nouveau' ? 'active' : '' ?>" href="<?= url('/prets/nouveau') ?>">Nouveau prêt</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container py-4">
        <?= $contenu ?>
    </main>

    <footer class="py-3 my-4 border-top">
        <p class="text-center text-body-secondary mb-0">© 2026 ITUniversity</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
