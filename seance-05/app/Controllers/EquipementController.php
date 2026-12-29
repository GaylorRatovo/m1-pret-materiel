<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $q = $this->requete->get('q');
        $this->vue('liste', ['q' => $q, 'equipements' => Equipement::tous($q)], 'Équipements');
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);
        if (!$equipement) {
            $this->erreur(404, 'Équipement introuvable.');
        }
        $this->vue('detail', ['equipement' => $equipement, 'prets' => Pret::deEquipement($id)], $equipement['reference']);
    }
}
