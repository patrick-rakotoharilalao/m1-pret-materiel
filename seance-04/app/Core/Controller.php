<?php

namespace App\Core;

abstract class Controller
{
    public function __construct(protected Request $requete)
    {
    }

    protected function vue(string $gabarit, array $donnees = [], string $titre = ''): void
    {
        echo vue($gabarit, $donnees, $titre);
    }

    protected function rediriger(string $chemin): never
    {
        rediriger($chemin);
    }

    public function erreur(int $code, string $message): never
    {
        erreur($code, $message);
    }
}
