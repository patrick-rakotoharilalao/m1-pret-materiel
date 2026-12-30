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
    $chemin = parse_url(Flight::request()->url, PHP_URL_PATH) ?? '/';
    $chemin = rtrim($chemin, '/');
    return $chemin === '' ? '/' : $chemin;
}

function afficher(string $gabarit, array $donnees = [], string $titre = ''): void
{
    $titre = $titre !== '' ? $titre : 'Équipements | ' . NOM_APPLICATION;

    Flight::render($gabarit, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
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
    afficher(
        'erreur',
        ['code' => $code, 'message' => $message],
        'Erreur ' . $code . ' | ' . NOM_APPLICATION
    );
    exit;
}
