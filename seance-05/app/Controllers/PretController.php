<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;
use Throwable;

class PretController extends Controller
{
    public function retards(): void
    {
        $this->vue('retards', [
            'prets' => Pret::enRetard(),
        ], 'Prêts en retard | ' . NOM_APPLICATION);
    }

    public function formulaire(): void
    {
        $equipements = Equipement::disponibles();
        $donnees = [
            'nom' => '',
            'email' => '',
            'equipement_id' => $this->requete->get('equipement'),
            'date_debut' => '',
            'date_fin' => '',
            'motif' => '',
        ];

        $this->afficherFormulaire($donnees, [], $equipements);
    }

    public function enregistrer(): void
    {
        $donnees = [
            'nom' => $this->requete->post('nom'),
            'email' => $this->requete->post('email'),
            'equipement_id' => $this->requete->post('equipement_id'),
            'date_debut' => $this->requete->post('date_debut'),
            'date_fin' => $this->requete->post('date_fin'),
            'motif' => $this->requete->post('motif'),
        ];

        $erreurs = Pret::valider($donnees);
        $equipementId = (int) $donnees['equipement_id'];

        if (!$erreurs) {
            try {
                Pret::enregistrer($donnees);
                definir_message('Prêt enregistré');
                $this->rediriger('/equipements/' . $equipementId);
            } catch (Throwable $e) {
                $erreurs[] = "L'enregistrement du prêt a échoué : l'équipement n'est plus disponible.";
            }
        }

        $equipements = Equipement::disponibles();
        $this->afficherFormulaire($donnees, $erreurs, $equipements);
    }

    public function retour(int $id): void
    {
        try {
            $equipementId = Pret::rendre($id);
        } catch (Throwable $e) {
            $this->erreur(500, 'Le retour du prêt a échoué.');
        }

        if ($equipementId === null) {
            $this->erreur(404, 'Prêt introuvable.');
        }

        definir_message('Retour enregistré');
        $this->rediriger('/equipements/' . $equipementId);
    }

    private function afficherFormulaire(array $donnees, array $erreurs, array $equipements): void
    {
        $this->vue('formulaire', [
            'donnees' => $donnees,
            'erreurs' => $erreurs,
            'equipements' => $equipements,
        ], 'Nouveau prêt | ' . NOM_APPLICATION);
    }
}
