<?php
$filename = basename($_SERVER['SCRIPT_NAME']);
// echo $filename; // Outputs: index.php
?>
<header>
    <title>
        <?= e($titre ?? 'Prêt de matériel') ?> | Prêt de matériel
    </title>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid bg-light bg-gradient text-dark">
            <a href="index.php" class="navbar-brand">Prêt de matériel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?= ($pageActive ?? '') === 'index' ? 'active' : '' ?>"
                            href="index.php">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($pageActive ?? '') === 'list' ? 'active' : '' ?>"
                            href="list.php">Équipements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($pageActive ?? '') === 'formulaire' ? 'active' : '' ?>"
                            href="formulaire.php">Nouveau prêt</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>