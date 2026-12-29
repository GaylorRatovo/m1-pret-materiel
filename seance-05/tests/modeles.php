<?php
define('DB_FILE', sys_get_temp_dir() . '/pret-test-' . getmypid() . '.sqlite');

require __DIR__ . '/../config/config.php';
require __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

Database::connexion()->exec(file_get_contents(RACINE . '/schema.sql'));

$echecs = 0;

function verifier(bool $condition, string $message): void
{
    global $echecs;
    echo ($condition ? 'OK     ' : 'ÉCHEC  ') . $message . PHP_EOL;
    if (!$condition) {
        $echecs++;
    }
}

$valide = [
    'emprunteur'  => 'Test',
    'email'       => 'test@example.com',
    'equipement'  => 3,
    'date_sortie' => '2026-12-28',
    'date_retour' => '2026-12-30',
    'remarques'   => '',
];

verifier(count(Equipement::tous()) === 4, 'tous() sans recherche renvoie les 4 équipements');
verifier(array_column(Equipement::tous('ra'), 'reference') === ['CA-007', 'RP-003'], "tous('ra') ne garde que Caméra et Raspberry Pi");
verifier(Equipement::trouver(3)['reference'] === 'RP-003', 'trouver(3) renvoie RP-003');
verifier(Equipement::trouver(999) === false, 'trouver(999) renvoie false');
verifier(array_column(Equipement::disponibles(), 'id') === [3, 1], 'disponibles() renvoie les équipements 3 et 1');
verifier(Pret::valider($valide) === [], 'valider() accepte une saisie correcte');
verifier(Pret::valider(['email' => 'pas-un-email'] + $valide) === ["L'adresse e-mail n'est pas valide."], 'valider() refuse un e-mail invalide');
verifier(Pret::valider(['equipement' => 2] + $valide) === ["Cet équipement n'est pas disponible."], 'valider() refuse un équipement déjà prêté');
verifier(Pret::valider(['date_retour' => '2027-01-12'] + $valide) === ['Un prêt ne peut pas dépasser 14 jours.'], 'valider() refuse un prêt de 15 jours');
verifier(Pret::valider(['date_retour' => '2027-01-11'] + $valide) === [], 'valider() accepte un prêt de 14 jours');
verifier(array_column(Pret::enRetard(), 'emprunteur') === ['Hery'], 'enRetard() renvoie le prêt de Hery, prévu le 2026-12-20 et non rendu');

Pret::enregistrer($valide);
verifier(!Equipement::estDisponible(3), "enregistrer() passe l'équipement 3 à l'état Prêté");
$pret = Pret::deEquipement(3)[0];
verifier($pret['emprunteur'] === 'Test' && $pret['date_retour_effective'] === null, 'enregistrer() crée le prêt en cours');

Pret::rendre($pret['id']);
verifier(Equipement::trouver(3)['etat'] === 'Disponible', "rendre() remet l'équipement à Disponible");
verifier(Pret::trouver($pret['id'])['date_retour_effective'] === date('Y-m-d'), "rendre() note la date du jour");

Database::fermer();
unlink(DB_FILE);

echo PHP_EOL . ($echecs === 0 ? 'Toutes les vérifications réussissent.' : "$echecs vérification(s) en échec.") . PHP_EOL;
exit($echecs === 0 ? 0 : 1);
