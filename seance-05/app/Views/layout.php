<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(url('css/style.css')) ?>" rel="stylesheet">

    <title><?= e($titre ?? 'Équipements | ' . NOM_APPLICATION) ?></title>
    <?php
    $cheminActif = chemin_courant();
    $navAccueil = $cheminActif === '/';
    $navEquipements = $cheminActif === '/equipements' || str_starts_with($cheminActif, '/equipements/');
    $navNouveauPret = $cheminActif === '/prets/nouveau';
    $navRetards = $cheminActif === '/prets/retards';
    ?>
</head>

<body>

    <header>
        <nav class="navbar navbar-expand-md navbar-dark bg-primary">
            <div class="container-fluid">
                <a class="navbar-brand" href="<?= e(url('/')) ?>">
                    <?= e(NOM_APPLICATION) ?>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                    aria-controls="navbarMenu" aria-expanded="false" aria-label="Ouvrir la navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarMenu">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link <?= $navAccueil ? 'active' : '' ?>" href="<?= e(url('/')) ?>">
                                Accueil
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $navEquipements ? 'active' : '' ?>" href="<?= e(url('/equipements')) ?>">
                                Équipements
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $navNouveauPret ? 'active' : '' ?>" href="<?= e(url('/prets/nouveau')) ?>">
                                Nouveau prêt
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $navRetards ? 'active' : '' ?>" href="<?= e(url('/prets/retards')) ?>">
                                Retards
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <?php $message = lire_message(); ?>
    <?php if ($message !== null): ?>
        <div class="container mt-4">
            <div class="alert alert-success mb-0" role="alert"><?= e($message) ?></div>
        </div>
    <?php endif; ?>

    <?= $contenu ?? '' ?>

    <footer class="border-top py-3 text-center text-body-secondary small">
        <p class="mb-0">© 2026 ITUniversity</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>