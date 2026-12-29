<?php
require_once __DIR__ . '/../config/config.php';

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(?string $etat): string
{
    return match ($etat) {
        'Disponible' => 'text-bg-success',
        'Prêté' => 'text-bg-warning',
        'En panne' => 'text-bg-danger',
        default => 'text-bg-secondary',
    };
}

function url(string $chemin = ''): string
{
    return '/' . ltrim($chemin, '/');
}

function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
    $chemin = rtrim($chemin, '/');
    return $chemin === '' ? '/' : $chemin;
}

function vue(string $gabarit, array $donnees = [], string $titre = ''): string
{
    $titre = $titre !== '' ? $titre : 'Équipements | ' . NOM_APPLICATION;

    extract($donnees);
    ob_start();
    require RACINE . '/app/Views/' . $gabarit . '.php';
    $contenu = ob_get_clean();

    ob_start();
    require RACINE . '/app/Views/layout.php';
    return ob_get_clean();
}

function rediriger(string $chemin): never
{
    header('Location: ' . url($chemin));
    exit;
}

function definir_message(string $message): void
{
    $_SESSION['message'] = $message;
}

function lire_message(): ?string
{
    $message = $_SESSION['message'] ?? null;
    unset($_SESSION['message']);
    return $message;
}

function erreur(int $code, string $message): never
{
    http_response_code($code);
    echo vue(
        'erreur',
        ['code' => $code, 'message' => $message],
        'Erreur ' . $code . ' | ' . NOM_APPLICATION
    );
    exit;
}
