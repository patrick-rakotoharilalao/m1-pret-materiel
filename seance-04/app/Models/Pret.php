<?php

namespace App\Models;

use App\Core\Database;
use DateTime;
use RuntimeException;
use Throwable;

class Pret
{
    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT id, emprunteur, date_sortie, date_retour_prevue, date_retour_effective
            FROM prets
            WHERE equipement_id = :id
            ORDER BY date_sortie DESC'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetchAll();
    }

    public static function enRetard(): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT p.id, p.equipement_id, p.emprunteur, p.email, p.date_sortie, p.date_retour_prevue,
                    e.reference, e.designation
            FROM prets p
            JOIN equipements e ON e.id = p.equipement_id
            WHERE p.date_retour_effective IS NULL
              AND p.date_retour_prevue < :aujourd_hui
            ORDER BY p.date_retour_prevue'
        );
        $stmt->execute(['aujourd_hui' => date('Y-m-d')]);
        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        $nom = trim((string) ($valeurs['nom'] ?? ''));
        $email = trim((string) ($valeurs['email'] ?? ''));
        $equipementId = (int) ($valeurs['equipement_id'] ?? 0);
        $dateDebut = trim((string) ($valeurs['date_debut'] ?? ''));
        $dateFin = trim((string) ($valeurs['date_fin'] ?? ''));

        if ($nom === '') {
            $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse email est invalide.";
        }
        if (!Equipement::estDisponible($equipementId)) {
            $erreurs[] = 'Veuillez choisir un équipement disponible.';
        }

        $datesValides = self::dateValide($dateDebut) && self::dateValide($dateFin);
        if ($dateDebut === '' || $dateFin === '') {
            $erreurs[] = 'Les dates de début et de fin sont obligatoires.';
        } elseif (!$datesValides) {
            $erreurs[] = 'Le format des dates est invalide.';
        } elseif ($dateFin < $dateDebut) {
            $erreurs[] = 'La date de fin doit être postérieure ou égale à la date de début.';
        } elseif ((new DateTime($dateDebut))->diff(new DateTime($dateFin))->days > 14) {
            $erreurs[] = 'La durée du prêt ne peut pas dépasser 14 jours.';
        }

        return $erreurs;
    }

    public static function enregistrer(array $valeurs): int
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                VALUES (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques)'
            );
            $equipementId = (int) $valeurs['equipement_id'];
            $motif = trim((string) ($valeurs['motif'] ?? ''));
            $stmt->execute([
                'equipement_id' => $equipementId,
                'emprunteur' => $valeurs['nom'],
                'email' => $valeurs['email'],
                'date_sortie' => $valeurs['date_debut'],
                'date_retour_prevue' => $valeurs['date_fin'],
                'remarques' => $motif !== '' ? $motif : null,
            ]);
            $id = (int) $pdo->lastInsertId();

            $stmtEtat = $pdo->prepare(
                "UPDATE equipements SET etat = 'Prêté' WHERE id = :id AND etat = 'Disponible'"
            );
            $stmtEtat->execute(['id' => $equipementId]);
            if ($stmtEtat->rowCount() !== 1) {
                throw new RuntimeException("L'équipement n'est plus disponible.");
            }

            $pdo->commit();
            return $id;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public static function rendre(int $id): ?int
    {
        $pdo = Database::connexion();

        $stmt = $pdo->prepare('SELECT id, equipement_id, date_retour_effective FROM prets WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $pret = $stmt->fetch();
        if (!$pret) {
            return null;
        }

        $equipementId = (int) $pret['equipement_id'];

        if ($pret['date_retour_effective'] === null) {
            $pdo->beginTransaction();

            try {
                $stmtRetour = $pdo->prepare(
                    'UPDATE prets SET date_retour_effective = :date WHERE id = :id AND date_retour_effective IS NULL'
                );
                $stmtRetour->execute(['date' => date('Y-m-d'), 'id' => $id]);

                $stmtActifs = $pdo->prepare(
                    'SELECT COUNT(*) FROM prets WHERE equipement_id = :id AND date_retour_effective IS NULL'
                );
                $stmtActifs->execute(['id' => $equipementId]);

                if ((int) $stmtActifs->fetchColumn() === 0) {
                    $stmtEtat = $pdo->prepare(
                        "UPDATE equipements SET etat = 'Disponible' WHERE id = :id AND etat = 'Prêté'"
                    );
                    $stmtEtat->execute(['id' => $equipementId]);
                }

                $pdo->commit();
            } catch (Throwable $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $e;
            }
        }

        return $equipementId;
    }

    private static function dateValide(string $date): bool
    {
        $objet = DateTime::createFromFormat('Y-m-d', $date);
        return $objet !== false && $objet->format('Y-m-d') === $date;
    }
}
