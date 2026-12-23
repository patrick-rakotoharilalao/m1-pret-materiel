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
                    <tr>
                        <td>VP-001</td>
                        <td>Vidéoprojecteur</td>
                        <td>
                            <span class="badge bg-success">Disponible</span>
                        </td>
                        <td>
                            <a href="detail.php" class="btn btn-outline-primary btn-sm">
                                Voir
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td>VP-002</td>
                        <td>Câble réseaux</td>
                        <td>
                            <span class="badge bg-warning text-dark">Prêté</span>
                        </td>
                        <td>
                            <a href="detail.php" class="btn btn-outline-primary btn-sm">
                                Voir
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td>VP-003</td>
                        <td>Ordinateur portable</td>
                        <td>
                            <span class="badge bg-danger">En panne</span>
                        </td>
                        <td>
                            <a href="detail.php" class="btn btn-outline-primary btn-sm">
                                Voir
                            </a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>


    <footer class="border-top py-3 text-center text-body-secondary small">
        <p class="mb-0">© 2026 ITUniversity</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>