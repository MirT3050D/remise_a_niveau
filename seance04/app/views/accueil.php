<div class="text-center py-4">
    <h1 class="mb-3">Prêt de matériel</h1>
    <p class="lead mb-4">Gestion des équipements et des prêts de l'ITUniversity.</p>

    <?php if (!empty($stats)): ?>
        <div class="d-flex justify-content-center gap-3 mb-4">
            <?php foreach ($stats as $stat): ?>
                <div class="card">
                    <div class="card-body">
                        <span class="badge <?= classe_etat($stat['etat']) ?>"><?= e($stat['etat']) ?></span>
                        <div class="fs-3 mt-2"><?= (int) $stat['nb'] ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-center gap-2">
        <a class="btn btn-primary" href="<?= url('/equipements') ?>">Voir les équipements</a>
        <a class="btn btn-outline-primary" href="<?= url('/prets/nouveau') ?>">Nouveau prêt</a>
    </div>
</div>
