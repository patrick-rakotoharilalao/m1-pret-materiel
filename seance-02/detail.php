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
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

    <title>Équipements | Prêt de matériel</title>
</head>

<body>

    <header>
        <nav class="navbar navbar-expand-md navbar-dark bg-primary">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php">
                    Prêt de matériel
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                    aria-controls="navbarMenu" aria-expanded="false" aria-label="Ouvrir la navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarMenu">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">
                                Accueil
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="liste.php">
                                Équipements
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="formulaire.php">
                                Nouveau prêt
                            </a>
                        </li>
                    </ul>
                </div>

            </div>
        </nav>
    </header>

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

    <footer class="border-top py-3 text-center text-body-secondary small">
        <p class="mb-0">© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>