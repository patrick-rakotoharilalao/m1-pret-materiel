<main class="container my-5">
    <h2 class="mb-4">Nouveau prêt</h2>

    <?php if ($erreurs): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= e($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= e(url('/prets/nouveau')) ?>">
        <div class="mb-3">
            <label for="nom" class="form-label">Nom de l'emprunteur</label>
            <input type="text" class="form-control w-100" id="nom" name="nom" value="<?= e($donnees['nom']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email de l'emprunteur</label>
            <input type="email" class="form-control w-100" id="email" name="email" value="<?= e($donnees['email']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="equipement" class="form-label">Équipement</label>
            <select class="form-select w-100" id="equipement" name="equipement_id" required>
                <option value="">Choisir un équipement</option>
                <?php foreach ($equipements as $eq): ?>
                    <option value="<?= (int) $eq['id'] ?>" <?= (string) $eq['id'] === (string) $donnees['equipement_id'] ? 'selected' : '' ?>>
                        <?= e($eq['reference'] . ' · ' . $eq['designation']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="row">
            <div class="col-12 col-md-6 mb-3">
                <label for="date_debut" class="form-label">Date de début</label>
                <input type="date" class="form-control w-100" id="date_debut" name="date_debut" value="<?= e($donnees['date_debut']) ?>" required>
            </div>

            <div class="col-12 col-md-6 mb-3">
                <label for="date_fin" class="form-label">Date de fin</label>
                <input type="date" class="form-control w-100" id="date_fin" name="date_fin" value="<?= e($donnees['date_fin']) ?>" required>
            </div>
        </div>

        <div class="mb-3">
            <label for="motif" class="form-label">Motif du prêt</label>
            <textarea class="form-control w-100" id="motif" name="motif" rows="3"><?= e($donnees['motif']) ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary w-100">Enregistrer le prêt</button>
    </form>
</main>
