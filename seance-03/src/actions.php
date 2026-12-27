<?php
function action_accueil(): void
{
    echo vue('accueil', [], 'Accueil | ' . NOM_APPLICATION);
}

function action_liste(): void
{
    $pdo = connecter();

    $q = isset($_GET['q']) && is_scalar($_GET['q']) ? trim((string) $_GET['q']) : '';

    $etats = ['Disponible', 'Prêté', 'En panne'];
    $etat = isset($_GET['etat']) && is_string($_GET['etat']) && in_array($_GET['etat'], $etats, true)
        ? $_GET['etat']
        : '';

    $conditions = [];
    $parametres = [];
    if ($q !== '') {
        $conditions[] = "designation LIKE :q ESCAPE '!'";
        $parametres['q'] = '%' . strtr($q, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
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

    $stmt = $pdo->prepare($sql);
    $stmt->execute($parametres);
    $equipements = $stmt->fetchAll();

    echo vue('liste', [
        'q' => $q,
        'etat' => $etat,
        'etats' => $etats,
        'equipements' => $equipements,
    ], 'Équipements | ' . NOM_APPLICATION);
}

function action_detail(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT id, reference, designation, etat FROM equipements WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $equipement = $stmt->fetch();

    if (!$equipement) {
        erreur(404, 'Équipement introuvable.');
    }

    $stmtPrets = $pdo->prepare(
        'SELECT id, emprunteur, date_sortie, date_retour_prevue, date_retour_effective
        FROM prets
        WHERE equipement_id = :id
        ORDER BY date_sortie DESC'
    );
    $stmtPrets->execute(['id' => $id]);
    $prets = $stmtPrets->fetchAll();

    echo vue('detail', [
        'equipement' => $equipement,
        'prets' => $prets,
    ], $equipement['reference'] . ' · ' . $equipement['designation'] . ' | ' . NOM_APPLICATION);
}

function afficher_formulaire(array $donnees, array $erreurs, array $equipements): void
{
    echo vue('formulaire', [
        'donnees' => $donnees,
        'erreurs' => $erreurs,
        'equipements' => $equipements,
    ], 'Nouveau prêt | ' . NOM_APPLICATION);
}

function action_formulaire(): void
{
    $pdo = connecter();
    $equipements = $pdo->query(
        "SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY designation"
    )->fetchAll();

    $equipementInitial = isset($_GET['equipement']) && is_scalar($_GET['equipement'])
        ? (string) $_GET['equipement']
        : '';

    $donnees = [
        'nom' => '',
        'email' => '',
        'equipement_id' => $equipementInitial,
        'date_debut' => '',
        'date_fin' => '',
        'motif' => '',
    ];

    afficher_formulaire($donnees, [], $equipements);
}

function action_enregistrer(): void
{
    $pdo = connecter();

    $donnees = [
        'nom' => '',
        'email' => '',
        'equipement_id' => '',
        'date_debut' => '',
        'date_fin' => '',
        'motif' => '',
    ];

    foreach ($donnees as $cle => $valeur) {
        $brut = $_POST[$cle] ?? '';
        $donnees[$cle] = is_string($brut) ? trim($brut) : '';
    }

    $erreurs = [];

    if ($donnees['nom'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($donnees['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse email est invalide.";
    }

    $equipementId = (int) $donnees['equipement_id'];
    $stmtEquipement = $pdo->prepare('SELECT etat FROM equipements WHERE id = :id');
    $stmtEquipement->execute(['id' => $equipementId]);
    $etatEquipement = $stmtEquipement->fetchColumn();
    if ($etatEquipement !== 'Disponible') {
        $erreurs[] = 'Veuillez choisir un équipement disponible.';
    }

    $datesValides = true;
    foreach (['date_debut', 'date_fin'] as $champDate) {
        $date = DateTime::createFromFormat('Y-m-d', $donnees[$champDate]);
        if (!$date || $date->format('Y-m-d') !== $donnees[$champDate]) {
            $datesValides = false;
        }
    }

    if ($donnees['date_debut'] === '' || $donnees['date_fin'] === '') {
        $erreurs[] = 'Les dates de début et de fin sont obligatoires.';
    } elseif (!$datesValides) {
        $erreurs[] = 'Le format des dates est invalide.';
    } elseif ($donnees['date_fin'] < $donnees['date_debut']) {
        $erreurs[] = 'La date de fin doit être postérieure ou égale à la date de début.';
    }

    if (!$erreurs) {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                VALUES (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques)'
            );
            $stmt->execute([
                'equipement_id' => $equipementId,
                'emprunteur' => $donnees['nom'],
                'email' => $donnees['email'],
                'date_sortie' => $donnees['date_debut'],
                'date_retour_prevue' => $donnees['date_fin'],
                'remarques' => $donnees['motif'] !== '' ? $donnees['motif'] : null,
            ]);

            $stmtEtat = $pdo->prepare(
                "UPDATE equipements SET etat = 'Prêté' WHERE id = :id AND etat = 'Disponible'"
            );
            $stmtEtat->execute(['id' => $equipementId]);
            if ($stmtEtat->rowCount() !== 1) {
                throw new RuntimeException("L'équipement n'est plus disponible.");
            }

            $pdo->commit();
            definir_message('Prêt enregistré');
            rediriger('/equipements/' . $equipementId);
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erreurs[] = "L'enregistrement du prêt a échoué : l'équipement n'est plus disponible.";
        }
    }

    $equipements = $pdo->query(
        "SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY designation"
    )->fetchAll();

    afficher_formulaire($donnees, $erreurs, $equipements);
}

function action_retour(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT id, equipement_id, date_retour_effective FROM prets WHERE id = :id');
    $stmt->execute(['id' => $id]);
    $pret = $stmt->fetch();

    if (!$pret) {
        erreur(404, 'Prêt introuvable.');
    }

    if ($pret['date_retour_effective'] === null) {
        try {
            $pdo->beginTransaction();

            $stmtRetour = $pdo->prepare(
                'UPDATE prets SET date_retour_effective = :date WHERE id = :id AND date_retour_effective IS NULL'
            );
            $stmtRetour->execute(['date' => date('Y-m-d'), 'id' => $id]);

            $stmtActifs = $pdo->prepare(
                'SELECT COUNT(*) FROM prets WHERE equipement_id = :id AND date_retour_effective IS NULL'
            );
            $stmtActifs->execute(['id' => $pret['equipement_id']]);

            if ((int) $stmtActifs->fetchColumn() === 0) {
                $stmtEtat = $pdo->prepare(
                    "UPDATE equipements SET etat = 'Disponible' WHERE id = :id AND etat = 'Prêté'"
                );
                $stmtEtat->execute(['id' => $pret['equipement_id']]);
            }

            $pdo->commit();
            definir_message('Retour enregistré');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            erreur(500, 'Le retour du prêt a échoué.');
        }
    }

    rediriger('/equipements/' . (int) $pret['equipement_id']);
}
