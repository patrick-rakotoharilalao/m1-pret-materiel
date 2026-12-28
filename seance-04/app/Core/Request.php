<?php

namespace App\Core;

class Request
{
    public function methode(): string
    {
        return $_SERVER['REQUEST_METHOD'] ?? 'GET';
    }

    public function chemin(): string
    {
        $chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
        $chemin = rtrim($chemin, '/');
        return $chemin === '' ? '/' : $chemin;
    }

    public function get(string $cle): string
    {
        return $this->nettoyer($_GET[$cle] ?? '');
    }

    public function post(string $cle): string
    {
        return $this->nettoyer($_POST[$cle] ?? '');
    }

    private function nettoyer(mixed $valeur): string
    {
        if (is_string($valeur)) {
            return trim($valeur);
        }
        if (is_scalar($valeur)) {
            return trim((string) $valeur);
        }
        return '';
    }
}
