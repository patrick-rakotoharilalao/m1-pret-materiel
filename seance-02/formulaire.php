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
        <form>
            <div class="mb-3">
                <label for="nom" class="form-label">Nom de l'emprunteur</label>
                <input type="text" class="form-control w-100" id="nom">
            </div>
            <div class="mb-3">
                <label for="equipement" class="form-label">Équipement</label>
                <select class="form-select w-100" id="equipement">
                    <option selected>Choisir un équipement</option>
                    <option>Vidéoprojecteur</option>
                    <option>Ordinateur portable</option>
                    <option>Câble réseau</option>
                </select>
            </div>
            <div class="row">
                <div class="col-12 col-md-6 mb-3">
                    <label for="date_debut" class="form-label">Date de début</label>
                    <input type="date" class="form-control w-100" id="date_debut">
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label for="date_fin" class="form-label">Date de fin</label>
                    <input type="date" class="form-control w-100" id="date_fin">
                </div>
            </div>

            <div class="mb-3">
                <label for="motif" class="form-label">Motif du prêt</label>
                <textarea class="form-control w-100" id="motif" rows="3"></textarea>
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