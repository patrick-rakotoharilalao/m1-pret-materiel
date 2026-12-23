<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$q = isset($_GET['q']) && is_scalar($_GET['q']) ? trim((string) $_GET['q']) : '';

$etats = ['Disponible', 'Prêté', 'En panne'];
$etat = isset($_GET['etat']) && in_array($_GET['etat'], $etats, true) ? $_GET['etat'] : '';

$conditions = [];
$parametres = [];
if ($q !== '') {
    $conditions[] = "designation LIKE :q ESCAPE '!'";
    $parametres['q'] = '%' . strtr($q, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
}
if ($etat !== '') {
    $conditions[] = 'etat = :etat';
    $parametres['etat'] = $etat;
}

$sql = 'SELECT * FROM equipements';
if ($conditions) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}
$sql .= ' ORDER BY reference';

$stmt = $pdo->prepare($sql);
$stmt->execute($parametres);
$equipements = $stmt->fetchAll();

$titre = 'Équipements | Prêt de matériel';
require __DIR__ . '/inc/header.php';
?>

<main class="container my-5">

    <h2 class="mb-4">Équipements</h2>
    <form method="get" action="liste.php" class="d-flex flex-wrap flex-md-nowrap gap-2 mb-3">
        <input type="search" class="form-control" name="q" value="<?= e($q) ?>" placeholder="Rechercher une désignation" aria-label="Rechercher une désignation">
        <select class="form-select w-auto" name="etat" aria-label="Filtrer par état">
            <option value="">Tous les états</option>
            <?php foreach ($etats as $choix): ?>
                <option value="<?= e($choix) ?>" <?= $choix === $etat ? 'selected' : '' ?>><?= e($choix) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary">Rechercher</button>
        <a href="liste.php" class="btn btn-outline-secondary">Réinitialiser</a>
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