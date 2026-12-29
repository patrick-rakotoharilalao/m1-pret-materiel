<main class="container my-5">
    <a href="<?= e(url('/equipements')) ?>">← Retour à la liste</a>

    <div class="card my-3">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h1 class="h5 mb-0"><?= e($equipement['reference'] . ' · ' . $equipement['designation']) ?></h1>
                <span class="badge <?= e(classe_etat($equipement['etat'])) ?>"><?= e($equipement['etat']) ?></span>
            </div>
            <?php if ($equipement['etat'] === 'Disponible'): ?>
                <a href="<?= e(url('/prets/nouveau?equipement=' . (int) $equipement['id'])) ?>" class="btn btn-primary mt-3">Emprunter</a>
            <?php endif; ?>
        </div>
    </div>

    <h2 class="h5">Historique des prêts</h2>
    <?php if (!$prets): ?>
        <p>Aucun prêt enregistré pour cet équipement.</p>
    <?php else: ?>
        <ul class="list-group">
            <?php foreach ($prets as $pret): ?>
                <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span>
                        <?= e($pret['emprunteur']) ?> ·
                        <?= e(date('d/m', strtotime($pret['date_sortie']))) ?> →
                        <?= e(date('d/m', strtotime($pret['date_retour_prevue']))) ?>
                        <?php if ($pret['date_retour_effective'] === null): ?>
                            <span class="badge text-bg-warning">En cours</span>
                        <?php else: ?>
                            (retourné le <?= e(date('d/m', strtotime($pret['date_retour_effective']))) ?>)
                        <?php endif; ?>
                    </span>
                    <?php if ($pret['date_retour_effective'] === null): ?>
                        <form method="post" action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>" class="mb-0">
                            <button type="submit" class="btn btn-sm btn-outline-success">Marquer rendu</button>
                        </form>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</main>
