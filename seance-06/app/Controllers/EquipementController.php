<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    public function liste(): void
    {
        $q = trim((string) (Flight::request()->query->q ?? ''));
        $etats = ['Disponible', 'Prêté', 'En panne'];
        $etatBrut = trim((string) (Flight::request()->query->etat ?? ''));
        $etat = in_array($etatBrut, $etats, true) ? $etatBrut : '';

        $equipements = Equipement::tous($q, $etat);

        afficher('liste', [
            'q' => $q,
            'etat' => $etat,
            'etats' => $etats,
            'equipements' => $equipements,
        ], 'Équipements | ' . NOM_APPLICATION);
    }

    public function detail(string $id): void
    {
        $id = (int) $id;
        $equipement = Equipement::trouver($id);
        if (!$equipement) {
            erreur(404, 'Équipement introuvable.');
        }

        $prets = Pret::deEquipement($id);

        afficher('detail', [
            'equipement' => $equipement,
            'prets' => $prets,
        ], $equipement['reference'] . ' · ' . $equipement['designation'] . ' | ' . NOM_APPLICATION);
    }

    public function apiListe(): void
    {
        Flight::json(Equipement::tous());
    }

    public function apiDetail(string $id): void
    {
        $equipement = Equipement::trouver((int) $id);
        if (!$equipement) {
            Flight::json(['erreur' => 'Équipement introuvable.'], 404);
            return;
        }

        Flight::json($equipement);
    }
}
