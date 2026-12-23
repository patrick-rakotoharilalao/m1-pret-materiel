<?php
$pageActive = $pageActive ?? basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

    <title><?= e($titre ?? 'Équipements | Prêt de matériel') ?></title>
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
                            <a class="nav-link <?= $pageActive === 'index.php' ? 'active' : '' ?>" href="index.php">
                                Accueil
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $pageActive === 'liste.php' ? 'active' : '' ?>" href="liste.php">
                                Équipements
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $pageActive === 'formulaire.php' ? 'active' : '' ?>" href="formulaire.php">
                                Nouveau prêt
                            </a>
                        </li>
                    </ul>
                </div>

            </div>
        </nav>
    </header>