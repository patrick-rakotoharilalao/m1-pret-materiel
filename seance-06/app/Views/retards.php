<main class="container my-5">
    <h2 class="mb-4">Prêts en retard</h2>

    <?php if (!$prets): ?>
        <p>Aucun prêt en retard.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Équipement</th>
                        <th>Emprunteur</th>
                        <th>Date de sortie</th>
                        <th>Retour prévu</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($prets as $pret): ?>
                        <tr>
                            <td>
                                <a href="<?= e(url('/equipements/' . (int) $pret['equipement_id'])) ?>">
                                    <?= e($pret['reference'] . ' · ' . $pret['designation']) ?>
                                </a>
                            </td>
                            <td><?= e($pret['emprunteur']) ?></td>
                            <td><?= e(date('d/m/Y', strtotime($pret['date_sortie']))) ?></td>
                            <td><?= e(date('d/m/Y', strtotime($pret['date_retour_prevue']))) ?></td>
                            <td>
                                <form method="post" action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>" class="mb-0">
                                    <button type="submit" class="btn btn-sm btn-outline-success">Marquer rendu</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
