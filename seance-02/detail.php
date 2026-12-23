<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$id = (int) filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

$stmt = $pdo->prepare("SELECT id, reference, designation, etat FROM equipements WHERE id = :id");
$stmt->execute(['id' => $id]);
$equipement = $stmt->fetch();

$prets = [];
if ($equipement) {
    $stmtPrets = $pdo->prepare(
        'SELECT emprunteur, date_sortie, date_retour_prevue, date_retour_effective
        FROM prets
        WHERE equipement_id = :id
        ORDER BY date_sortie DESC'
    );
    $stmtPrets->execute(['id' => $id]);
    $prets = $stmtPrets->fetchAll();
} else {
    http_response_code(404);
}

$classesEtat = [
    'Disponible' => 'text-bg-success',
    'Prêté' => 'text-bg-warning',
    'En panne' => 'text-bg-danger',
];

$titre = ($equipement ? $equipement['reference'] . ' · ' . $equipement['designation'] : 'Équipement introuvable') . ' | Prêt de matériel';
$pageActive = 'liste.php';
require __DIR__ . '/inc/header.php';
?>

<main class="container my-5">
    <a href="liste.php">← Retour à la liste</a>

    <?php if (!$equipement): ?>
        <div class="alert alert-danger my-3">Équipement introuvable.</div>
    <?php else: ?>
        <div class="card my-3">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h1 class="h5 mb-0"><?= e($equipement['reference'] . ' · ' . $equipement['designation']) ?></h1>
                    <span class="badge <?= $classesEtat[$equipement['etat']] ?? 'text-bg-secondary' ?>"><?= e($equipement['etat']) ?></span>
                </div>
                <?php if ($equipement['etat'] === 'Disponible'): ?>
                    <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary mt-3">Emprunter</a>
                <?php endif; ?>
            </div>
        </div>

        <h2 class="h5">Historique des prêts</h2>
        <?php if (!$prets): ?>
            <p>Aucun prêt enregistré pour cet équipement.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($prets as $pret): ?>
                    <li>
                        <?= e($pret['emprunteur']) ?> ·
                        <?= e(date('d/m', strtotime($pret['date_sortie']))) ?> →
                        <?= e(date('d/m', strtotime($pret['date_retour_prevue']))) ?>
                        <?php if ($pret['date_retour_effective'] === null): ?>
                            <span class="badge text-bg-warning">En cours</span>
                        <?php else: ?>
                            (retourné le <?= e(date('d/m', strtotime($pret['date_retour_effective']))) ?>)
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    <?php endif; ?>
</main>

<?php require __DIR__ . '/inc/footer.php'; ?>