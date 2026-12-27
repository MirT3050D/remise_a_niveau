<div class="d-flex flex-column align-items-center row-gap-3">
    <h2>Équipements</h2>

    <form action="<?= url('/equipements') ?>" method="get" class="d-flex gap-2 align-items-center">
        <label for="recherche_designation" class="form-label mb-0">Désignation</label>
        <input class="form-control" type="text" name="q" id="recherche_designation" value="<?= e($recherche) ?>">
        <button class="btn btn-primary" type="submit">Rechercher</button>
    </form>

    <?php if (empty($equipements)): ?>
        <p class="text-body-secondary">Aucun équipement.</p>
    <?php else: ?>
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
                        <td>
                            <span class="badge <?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span>
                        </td>
                        <td>
                            <a class="btn btn-sm btn-outline-primary" href="<?= url('/equipements/' . (int) $eq['id']) ?>">Voir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
