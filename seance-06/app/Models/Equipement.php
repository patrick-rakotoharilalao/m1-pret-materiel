<?php

namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(string $recherche = '', string $etat = ''): array
    {
        $conditions = [];
        $parametres = [];

        if ($recherche !== '') {
            $conditions[] = "designation LIKE :recherche ESCAPE '!'";
            $parametres['recherche'] = '%' . strtr($recherche, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        }
        if ($etat !== '') {
            $conditions[] = 'etat = :etat';
            $parametres['etat'] = $etat;
        }

        $sql = 'SELECT * FROM equipements';
        if ($conditions) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }
        $sql .= ' ORDER BY reference';

        $stmt = Database::connexion()->prepare($sql);
        $stmt->execute($parametres);
        return $stmt->fetchAll();
    }

    public static function disponibles(): array
    {
        $stmt = Database::connexion()->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY designation");
        return $stmt->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connexion()->prepare('SELECT etat FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $etat = $stmt->fetchColumn();
        return $etat === 'Disponible';
    }

    public static function decompte(): array
    {
        $stmt = Database::connexion()->query('SELECT etat, COUNT(*) as total FROM equipements GROUP BY etat');
        return $stmt->fetchAll();
    }
}
