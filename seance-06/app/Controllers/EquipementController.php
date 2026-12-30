<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    public function liste(): void
    {
        $recherche = trim((string) (Flight::request()->query->q ?? ''));
        afficher('liste', ['q' => $recherche, 'equipements' => Equipement::tous($recherche)], 'Équipements');
    }

    public function detail(string $id): void
    {
        $equipement = Equipement::trouver((int) $id);
        if (!$equipement) {
            erreur(404, 'Équipement introuvable.');
        }
        afficher('detail', ['equipement' => $equipement, 'prets' => Pret::deEquipement((int) $id)], $equipement['reference']);
    }
}
