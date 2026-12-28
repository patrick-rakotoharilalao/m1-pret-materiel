<main class="container my-5">
    <div class="alert alert-danger">
        <h1 class="h4">Erreur <?= e((string) $code) ?></h1>
        <p class="mb-0"><?= e($message) ?></p>
    </div>
    <a href="<?= e(url('/')) ?>">← Retour à l'accueil</a>
</main>
