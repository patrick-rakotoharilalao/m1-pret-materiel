<?php

namespace App\Controllers;

class AccueilController
{
    public function index(): void
    {
        echo vue('accueil', [], 'Accueil | ' . NOM_APPLICATION);
    }
}
