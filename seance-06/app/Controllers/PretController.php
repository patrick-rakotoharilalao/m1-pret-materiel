<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;
use Throwable;

class PretController
{
    public function retards(): void
    {
        afficher('retards', [
            'prets' => Pret::enRetard(),
        ], 'Prêts en retard | ' . NOM_APPLICATION);
    }

    public function formulaire(): void
    {
        $equipements = Equipement::disponibles();
        $donnees = [
            'nom' => '',
            'email' => '',
            'equipement_id' => trim((string) (Flight::request()->query->equipement ?? '')),
            'date_debut' => '',
            'date_fin' => '',
            'motif' => '',
        ];

        $this->afficherFormulaire($donnees, [], $equipements);
    }

    public function enregistrer(): void
    {
        $donnees = [
            'nom' => trim((string) (Flight::request()->data->nom ?? '')),
            'email' => trim((string) (Flight::request()->data->email ?? '')),
            'equipement_id' => trim((string) (Flight::request()->data->equipement_id ?? '')),
            'date_debut' => trim((string) (Flight::request()->data->date_debut ?? '')),
            'date_fin' => trim((string) (Flight::request()->data->date_fin ?? '')),
            'motif' => trim((string) (Flight::request()->data->motif ?? '')),
        ];

        $erreurs = Pret::valider($donnees);
        $equipementId = (int) $donnees['equipement_id'];

        if (!$erreurs) {
            try {
                Pret::enregistrer($donnees);
                definir_message('Prêt enregistré');
                Flight::redirect('/equipements/' . $equipementId);
                return;
            } catch (Throwable $e) {
                $erreurs[] = "L'enregistrement du prêt a échoué : l'équipement n'est plus disponible.";
            }
        }

        $equipements = Equipement::disponibles();
        $this->afficherFormulaire($donnees, $erreurs, $equipements);
    }

    public function retour(string $id): void
    {
        $id = (int) $id;
        try {
            $equipementId = Pret::rendre($id);
        } catch (Throwable $e) {
            erreur(500, 'Le retour du prêt a échoué.');
        }

        if ($equipementId === null) {
            erreur(404, 'Prêt introuvable.');
        }

        definir_message('Retour enregistré');
        Flight::redirect('/equipements/' . $equipementId);
    }

    private function afficherFormulaire(array $donnees, array $erreurs, array $equipements): void
    {
        afficher('formulaire', [
            'donnees' => $donnees,
            'erreurs' => $erreurs,
            'equipements' => $equipements,
        ], 'Nouveau prêt | ' . NOM_APPLICATION);
    }
}
