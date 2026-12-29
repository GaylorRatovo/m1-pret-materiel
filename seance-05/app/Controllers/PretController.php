<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class PretController
{
    public function formulaire(): void
    {
        $saisie = [
            'emprunteur'  => '',
            'email'       => '',
            'equipement'  => (int) champ('query', 'equipement'),
            'date_sortie' => '',
            'date_retour' => '',
            'remarques'   => '',
        ];
        $this->afficherFormulaire($saisie, []);
    }

    public function enregistrer(): void
    {
        $saisie = [
            'emprunteur'  => champ('data', 'emprunteur'),
            'email'       => champ('data', 'email'),
            'equipement'  => (int) champ('data', 'equipement'),
            'date_sortie' => champ('data', 'date_sortie'),
            'date_retour' => champ('data', 'date_retour'),
            'remarques'   => champ('data', 'remarques'),
        ];

        $erreurs = Pret::valider($saisie);
        if ($erreurs) {
            $this->afficherFormulaire($saisie, $erreurs);
            return;
        }

        Pret::enregistrer($saisie);
        Flight::redirect('/equipements/' . $saisie['equipement']);
    }

    public function retour(string $id): void
    {
        $pret = Pret::trouver((int) $id);
        if (!$pret) {
            erreur(404, 'Prêt introuvable.');
        }
        if ($pret['date_retour_effective'] !== null) {
            erreur(409, 'Ce prêt a déjà été rendu.');
        }

        Pret::rendre((int) $id);
        Flight::redirect('/equipements/' . $pret['equipement_id']);
    }

    public function retards(): void
    {
        afficher('retards', ['prets' => Pret::enRetard()], 'Prêts en retard');
    }

    private function afficherFormulaire(array $saisie, array $erreurs): void
    {
        afficher('formulaire', ['saisie' => $saisie, 'erreurs' => $erreurs, 'disponibles' => Equipement::disponibles()], 'Nouveau prêt');
    }
}
