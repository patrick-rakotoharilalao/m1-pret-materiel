<?php

define('RACINE', __DIR__ . '/..');
define('DB_FILE', sys_get_temp_dir() . '/pret-test-' . getmypid() . '.sqlite');
define('NOM_APPLICATION', 'Prêt de matériel');

require __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

@unlink(DB_FILE);
Database::connexion()->exec(file_get_contents(RACINE . '/schema.sql'));

$total = 0;
$reussis = 0;

function verifier(bool $condition, string $libelle): void
{
    global $total, $reussis;
    $total++;
    if ($condition) {
        $reussis++;
        echo "[OK] $libelle\n";
    } else {
        echo "[ECHEC] $libelle\n";
    }
}

verifier(count(Equipement::tous()) === 4, 'Equipement::tous() renvoie les 4 équipements');
verifier(count(Equipement::tous('Rasp')) === 1, 'Equipement::tous() filtre par désignation');
verifier(count(Equipement::tous('', 'Prêté')) === 1, 'Equipement::tous() filtre par état');
verifier(Equipement::trouver(1) !== false, 'Equipement::trouver(1) trouve un équipement');
verifier(Equipement::trouver(99999) === false, 'Equipement::trouver(99999) renvoie false');
verifier(count(Equipement::disponibles()) === 2, 'Equipement::disponibles() renvoie 2 équipements');
verifier(Equipement::estDisponible(1) === true, 'Equipement::estDisponible(1) est vrai');
verifier(Equipement::estDisponible(2) === false, 'Equipement::estDisponible(2) est faux');
verifier(count(Equipement::decompte()) === 3, 'Equipement::decompte() renvoie 3 états');

verifier(count(Pret::deEquipement(1)) === 2, 'Pret::deEquipement(1) renvoie 2 prêts');
verifier(Pret::deEquipement(99999) === [], 'Pret::deEquipement(99999) renvoie un tableau vide');

$retards = Pret::enRetard();
$emprunteursEnRetard = array_column($retards, 'emprunteur');
verifier(in_array('Hery', $emprunteursEnRetard, true), 'Pret::enRetard() inclut un prêt non rendu dépassé');
verifier(
    !in_array('Rakoto', $emprunteursEnRetard, true) && !in_array('Rasoa', $emprunteursEnRetard, true),
    'Pret::enRetard() exclut les prêts rendus'
);

$invalide = Pret::valider([
    'nom' => '',
    'email' => 'pas-un-email',
    'equipement_id' => '2',
    'date_debut' => '',
    'date_fin' => '',
]);
verifier(count($invalide) >= 4, 'Pret::valider() détecte les valeurs invalides');

$datesInversees = Pret::valider([
    'nom' => 'Test',
    'email' => 'test@example.com',
    'equipement_id' => '1',
    'date_debut' => '2026-12-30',
    'date_fin' => '2026-12-28',
]);
verifier(count($datesInversees) === 1, 'Pret::valider() refuse une date de fin antérieure');

$valide14Jours = Pret::valider([
    'nom' => 'Test',
    'email' => 'test@example.com',
    'equipement_id' => '1',
    'date_debut' => '2026-12-28',
    'date_fin' => '2027-01-11',
]);
verifier($valide14Jours === [], 'Pret::valider() accepte un prêt de 14 jours');

$tropLong = Pret::valider([
    'nom' => 'Test',
    'email' => 'test@example.com',
    'equipement_id' => '1',
    'date_debut' => '2026-12-28',
    'date_fin' => '2027-01-12',
]);
verifier(count($tropLong) === 1, 'Pret::valider() refuse un prêt de plus de 14 jours');

$valide = [
    'nom' => 'Test',
    'email' => 'test@example.com',
    'equipement_id' => '1',
    'date_debut' => '2026-12-28',
    'date_fin' => '2026-12-30',
    'motif' => '',
];
verifier(Pret::valider($valide) === [], 'Pret::valider() accepte des valeurs valides');

$idPret = Pret::enregistrer($valide);
verifier($idPret > 0, 'Pret::enregistrer() crée un prêt');
verifier(Equipement::estDisponible(1) === false, "Pret::enregistrer() passe l'équipement à Prêté");
verifier(count(Pret::deEquipement(1)) === 3, 'Pret::enregistrer() ajoute le prêt à l’historique');

verifier(Pret::rendre($idPret) === 1, 'Pret::rendre() renvoie l’équipement concerné');
verifier(Equipement::estDisponible(1) === true, 'Pret::rendre() remet l’équipement Disponible');
verifier(Pret::rendre(99999) === null, 'Pret::rendre(99999) renvoie null');

@unlink(DB_FILE);

echo "\n$reussis / $total vérifications réussies.\n";
exit($reussis === $total ? 0 : 1);
