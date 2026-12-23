<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();

$titre = 'Équipements | Prêt de matériel';
require __DIR__ . '/inc/header.php';
?>

<main class="container my-5">

    <h2 class="mb-4">Équipements</h2>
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
                        <td colspan="4" class="text-center text-muted">Aucun équipement</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($equipements as $eq): ?>
                        <tr>
                            <td><?= e($eq['reference']) ?></td>
                            <td><?= e($eq['designation']) ?></td>
                            <td>
                                <span class="badge <?= e($eq['etat']) === 'Disponible' ? 'bg-success' : (e($eq['etat']) === 'Prêté' ? 'bg-warning text-dark' : 'bg-danger') ?>">
                                    <?= e($eq['etat']) ?>
                                </span>
                            </td>
                            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<?php require __DIR__ . '/inc/footer.php'; ?>