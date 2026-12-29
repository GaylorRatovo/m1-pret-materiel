<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $saisie = [
            'emprunteur'  => '',
            'email'       => '',
            'equipement'  => (int) $this->requete->get('equipement'),
            'date_sortie' => '',
            'date_retour' => '',
            'remarques'   => '',
        ];
        $this->afficherFormulaire($saisie, []);
    }

    public function enregistrer(): void
    {
        $saisie = [
            'emprunteur'  => $this->requete->post('emprunteur'),
            'email'       => $this->requete->post('email'),
            'equipement'  => (int) $this->requete->post('equipement'),
            'date_sortie' => $this->requete->post('date_sortie'),
            'date_retour' => $this->requete->post('date_retour'),
            'remarques'   => $this->requete->post('remarques'),
        ];

        $erreurs = Pret::valider($saisie);
        if ($erreurs) {
            $this->afficherFormulaire($saisie, $erreurs);
            return;
        }

        Pret::enregistrer($saisie);
        $this->rediriger('/equipements/' . $saisie['equipement']);
    }

    public function retour(int $id): void
    {
        $pret = Pret::trouver($id);
        if (!$pret) {
            $this->erreur(404, 'Prêt introuvable.');
        }
        if ($pret['date_retour_effective'] !== null) {
            $this->erreur(409, 'Ce prêt a déjà été rendu.');
        }

        Pret::rendre($id);
        $this->rediriger('/equipements/' . $pret['equipement_id']);
    }

    public function retards(): void
    {
        $this->vue('retards', ['prets' => Pret::enRetard()], 'Prêts en retard');
    }

    private function afficherFormulaire(array $saisie, array $erreurs): void
    {
        $this->vue('formulaire', ['saisie' => $saisie, 'erreurs' => $erreurs, 'disponibles' => Equipement::disponibles()], 'Nouveau prêt');
    }
}
