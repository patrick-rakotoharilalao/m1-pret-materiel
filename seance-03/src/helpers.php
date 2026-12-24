<?php
require_once __DIR__ . '/config.php';

function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
    $chemin = rtrim($chemin, '/');
    return $chemin === '' ? '/' : $chemin;
}

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function erreur(int $code, string $message): never
{
    http_response_code($code);
    echo vue('erreur', ['code' => $code, 'message' => $message]);
    exit;
}

function vue(string $nom, array $donnees = []): string
{
    extract($donnees);
    ob_start();
    require RACINE . '/templates/' . $nom . '.php';
    $contenu = ob_get_clean();

    ob_start();
    require RACINE . '/templates/layout.php';
    return ob_get_clean();
}
