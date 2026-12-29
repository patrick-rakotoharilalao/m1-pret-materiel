<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $q = $this->requete->get('q');
        $etats = ['Disponible', 'Prêté', 'En panne'];
        $etatBrut = $this->requete->get('etat');
        $etat = in_array($etatBrut, $etats, true) ? $etatBrut : '';

        $equipements = Equipement::tous($q, $etat);

        $this->vue('liste', [
            'q' => $q,
            'etat' => $etat,
            'etats' => $etats,
            'equipements' => $equipements,
        ], 'Équipements | ' . NOM_APPLICATION);
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);
        if (!$equipement) {
            $this->erreur(404, 'Équipement introuvable.');
        }

        $prets = Pret::deEquipement($id);

        $this->vue('detail', [
            'equipement' => $equipement,
            'prets' => $prets,
        ], $equipement['reference'] . ' · ' . $equipement['designation'] . ' | ' . NOM_APPLICATION);
    }
}
