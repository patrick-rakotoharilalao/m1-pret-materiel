<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY designation")->fetchAll();

$erreurs = [];
$equipementInitial = isset($_GET['equipement']) && is_scalar($_GET['equipement']) ? (string) $_GET['equipement'] : '';
$donnees = [
    'nom' => '',
    'email' => '',
    'equipement_id' => $equipementInitial,
    'date_debut' => '',
    'date_fin' => '',
    'motif' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($donnees as $cle => $valeur) {
        $donnees[$cle] = trim($_POST[$cle] ?? '');
    }

    if ($donnees['nom'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($donnees['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse email est invalide.";
    }

    $equipementId = (int) $donnees['equipement_id'];
    $stmtEquipement = $pdo->prepare("SELECT etat FROM equipements WHERE id = :id");
    $stmtEquipement->execute(['id' => $equipementId]);
    $etatEquipement = $stmtEquipement->fetchColumn();
    if ($etatEquipement !== 'Disponible') {
        $erreurs[] = "Veuillez choisir un équipement disponible.";
    }

    $datesValides = true;
    foreach (['date_debut', 'date_fin'] as $champDate) {
        $date = DateTime::createFromFormat('Y-m-d', $donnees[$champDate]);
        if (!$date || $date->format('Y-m-d') !== $donnees[$champDate]) {
            $datesValides = false;
        }
    }

    if ($donnees['date_debut'] === '' || $donnees['date_fin'] === '') {
        $erreurs[] = 'Les dates de début et de fin sont obligatoires.';
    } elseif (!$datesValides) {
        $erreurs[] = 'Le format des dates est invalide.';
    } elseif ($donnees['date_fin'] < $donnees['date_debut']) {
        $erreurs[] = 'La date de fin doit être postérieure ou égale à la date de début.';
    }

    if (!$erreurs) {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                VALUES (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques)'
            );
            $stmt->execute([
                'equipement_id' => $equipementId,
                'emprunteur' => $donnees['nom'],
                'email' => $donnees['email'],
                'date_sortie' => $donnees['date_debut'],
                'date_retour_prevue' => $donnees['date_fin'],
                'remarques' => $donnees['motif'] !== '' ? $donnees['motif'] : null,
            ]);

            $stmtEtat = $pdo->prepare(
                "UPDATE equipements SET etat = 'Prêté' WHERE id = :id AND etat = 'Disponible'"
            );
            $stmtEtat->execute(['id' => $equipementId]);
            if ($stmtEtat->rowCount() !== 1) {
                throw new RuntimeException("L'équipement n'est plus disponible.");
            }

            $pdo->commit();
            header('Location: detail.php?id=' . $equipementId);
            exit;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erreurs[] = "L'enregistrement du prêt a échoué : l'équipement n'est plus disponible.";
        }
    }
}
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
                            <a class="nav-link" aria-current="page" href="index.php">
                                Accueil
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="liste.php">
                                Équipements
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="formulaire.php">
                                Nouveau prêt
                            </a>
                        </li>
                    </ul>
                </div>

            </div>
        </nav>
    </header>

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

        <form method="post" action="formulaire.php">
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

    <footer class="border-top py-3 text-center text-body-secondary small">
        <p class="mb-0">© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>