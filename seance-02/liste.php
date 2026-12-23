<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$q = isset($_GET['q']) && is_scalar($_GET['q']) ? trim((string) $_GET['q']) : '';

$sql = "SELECT * FROM equipements WHERE designation LIKE '%$q%' ORDER BY reference";
$equipements = $pdo->query($sql)->fetchAll();

$titre = 'Équipements | Prêt de matériel';
require __DIR__ . '/inc/header.php';
?>

    <main class="container my-5">

        <h2 class="mb-4">Équipements</h2>
        <form method="get" action="liste.php" class="d-flex gap-2 mb-3">
            <input type="search" class="form-control" name="q" value="<?= e($q) ?>" placeholder="Rechercher une désignation" aria-label="Rechercher une désignation">
            <button type="submit" class="btn btn-primary">Rechercher</button>
        </form>

        <pre><?= e($sql ?? '') ?></pre>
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
                            <td colspan="4" class="text-center text-muted">Aucun équipement<?= $q !== '' ? ' pour « ' . e($q) . ' »' : '' ?></td>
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