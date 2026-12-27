<div class="d-flex flex-column align-items-center row-gap-3">
    <div>
        <a href="<?= url('/equipements') ?>">&larr; Retour à la liste</a>
    </div>

    <div class="card w-50">
        <div class="card-body">
            <div class="d-flex align-items-center gap-3 mb-2">
                <h3 class="mb-0"><?= e($equipement['reference']) ?></h3>
                <h4 class="mb-0 text-body-secondary"><?= e($equipement['designation']) ?></h4>
                <span class="badge <?= classe_etat($equipement['etat']) ?>"><?= e($equipement['etat']) ?></span>
            </div>

            <?php if ($equipement['etat'] === 'Disponible'): ?>
                <a class="btn btn-primary mt-2" href="<?= url('/prets/nouveau') ?>?equipement=<?= (int) $equipement['id'] ?>">Emprunter</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="w-75">
        <h2>Historique des prêts</h2>
        <?php if (empty($prets)): ?>
            <p class="text-body-secondary">Aucun prêt enregistré pour cet équipement.</p>
        <?php else: ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Emprunteur</th>
                        <th>Sortie</th>
                        <th>Retour prévu</th>
                        <th>Retour effectif / Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($prets as $pret): ?>
                        <tr>
                            <td><?= e($pret['emprunteur']) ?></td>
                            <td><?= e($pret['date_sortie']) ?></td>
                            <td><?= e($pret['date_retour_prevue']) ?></td>
                            <td>
                                <?php if ($pret['date_retour_effective'] !== null): ?>
                                    <span class="text-success"><?= e($pret['date_retour_effective']) ?></span>
                                <?php else: ?>
                                    <form action="<?= url('/prets/' . (int) $pret['pret_id'] . '/retour') ?>" method="post">
                                        <button class="btn btn-sm btn-outline-success" type="submit">Enregistrer le retour</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
