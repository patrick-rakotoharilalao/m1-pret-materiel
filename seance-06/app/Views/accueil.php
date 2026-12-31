<main class="container my-5">
    <h2 class="mb-4"><?= e(NOM_APPLICATION) ?></h2>
    <p>Gérez les équipements et les prêts de matériel.</p>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-primary" href="<?= e(url('/equipements')) ?>">Voir les équipements</a>
        <a class="btn btn-outline-primary" href="<?= e(url('/prets/nouveau')) ?>">Nouveau prêt</a>
    </div>
</main>
