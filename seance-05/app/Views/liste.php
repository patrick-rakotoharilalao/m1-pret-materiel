<main class="container my-5">

    <h2 class="mb-4">Équipements</h2>
    <form method="get" action="<?= e(url('/equipements')) ?>" class="d-flex flex-wrap flex-md-nowrap gap-2 mb-3">
        <input type="search" class="form-control" name="q" value="<?= e($q) ?>" placeholder="Rechercher une désignation" aria-label="Rechercher une désignation">
        <select class="form-select w-auto" name="etat" aria-label="Filtrer par état">
            <option value="">Tous les états</option>
            <?php foreach ($etats as $choix): ?>
                <option value="<?= e($choix) ?>" <?= $choix === $etat ? 'selected' : '' ?>><?= e($choix) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary">Rechercher</button>
        <a href="<?= e(url('/equipements')) ?>" class="btn btn-outline-secondary">Réinitialiser</a>
    </form>

    <div class="table-responsive">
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
                <?php if (empty($equipements)): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted">Aucun équipement ne correspond à la recherche</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($equipements as $eq): ?>
                        <tr>
                            <td><?= e($eq['reference']) ?></td>
                            <td><?= e($eq['designation']) ?></td>
                            <td>
                                <span class="badge <?= e(classe_etat($eq['etat'])) ?>">
                                    <?= e($eq['etat']) ?>
                                </span>
                            </td>
                            <td><a class="btn btn-sm btn-outline-primary" href="<?= e(url('/equipements/' . (int) $eq['id'])) ?>">Voir</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>
