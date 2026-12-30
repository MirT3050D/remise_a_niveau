<div class="d-flex flex-column align-items-center row-gap-3">
    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger w-50">
            <ul class="mb-0">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= e($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <h2>Nouveau prêt</h2>

    <form action="<?= url('/prets/nouveau') ?>" method="post" class="w-50">
        <div class="mb-3">
            <label class="form-label" for="emprunteur">Nom de l'emprunteur</label>
            <input class="form-control" type="text" id="emprunteur" name="nom" value="<?= e($valeurs['nom']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label" for="email">E-mail</label>
            <input class="form-control" type="email" id="email" name="email" value="<?= e($valeurs['email']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label" for="equipement">Équipement</label>
            <select class="form-select" id="equipement" name="equipement">
                <?php foreach ($equipements as $eq): ?>
                    <option value="<?= (int) $eq['id'] ?>" <?= ((string) $eq['id'] === (string) $valeurs['equipement']) ? 'selected' : '' ?>>
                        <?= e($eq['reference'] . ' — ' . $eq['designation']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="row mb-3">
            <div class="col">
                <label class="form-label" for="date_sortie">Date de sortie</label>
                <input class="form-control" type="date" id="date_sortie" name="date_sortie" value="<?= e($valeurs['date_sortie']) ?>" required>
            </div>
            <div class="col">
                <label class="form-label" for="date_retour">Retour prévu</label>
                <input class="form-control" type="date" id="date_retour" name="date_retour" value="<?= e($valeurs['date_retour']) ?>" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label" for="remarques">Remarques</label>
            <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($valeurs['remarques']) ?></textarea>
        </div>

        <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
    </form>
</div>
