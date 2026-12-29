<?php
namespace App\Models;

use App\Core\Database;

class Pret
{
    public const DUREE_MAX = 14;

    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC, id DESC');
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

    public static function enRetard(): array
    {
        $stmt = Database::connexion()->prepare('SELECT prets.*, equipements.reference, equipements.designation
                                                FROM prets JOIN equipements ON equipements.id = prets.equipement_id
                                                WHERE prets.date_retour_effective IS NULL AND prets.date_retour_prevue < :jour
                                                ORDER BY prets.date_retour_prevue');
        $stmt->execute([':jour' => date('Y-m-d')]);
        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];
        if ($valeurs['emprunteur'] === '') {
            $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
        }
        if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'adresse e-mail n'est pas valide.";
        }
        if (!date_create_from_format('Y-m-d', $valeurs['date_sortie']) || !date_create_from_format('Y-m-d', $valeurs['date_retour'])) {
            $erreurs[] = 'Les deux dates sont obligatoires.';
        } elseif ($valeurs['date_retour'] < $valeurs['date_sortie']) {
            $erreurs[] = 'Le retour prévu ne peut pas être avant la date de sortie.';
        } elseif (date_create($valeurs['date_sortie'])->diff(date_create($valeurs['date_retour']))->days > self::DUREE_MAX) {
            $erreurs[] = 'Un prêt ne peut pas dépasser ' . self::DUREE_MAX . ' jours.';
        }
        if (!Equipement::estDisponible($valeurs['equipement'])) {
            $erreurs[] = "Cet équipement n'est pas disponible.";
        }
        return $erreurs;
    }

    public static function enregistrer(array $valeurs): void
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();
        $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                       VALUES (:equipement, :emprunteur, :email, :sortie, :retour, :remarques)')
            ->execute([
                ':equipement' => $valeurs['equipement'],
                ':emprunteur' => $valeurs['emprunteur'],
                ':email'      => $valeurs['email'],
                ':sortie'     => $valeurs['date_sortie'],
                ':retour'     => $valeurs['date_retour'],
                ':remarques'  => $valeurs['remarques'] ?: null,
            ]);
        $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id")
            ->execute([':id' => $valeurs['equipement']]);
        $pdo->commit();
    }

    public static function rendre(int $id): void
    {
        $pret = self::trouver($id);
        $pdo = Database::connexion();
        $pdo->beginTransaction();
        $pdo->prepare('UPDATE prets SET date_retour_effective = :jour WHERE id = :id')
            ->execute([':jour' => date('Y-m-d'), ':id' => $id]);
        $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = :id")
            ->execute([':id' => $pret['equipement_id']]);
        $pdo->commit();
    }
}
