<?php
function action_accueil(): void
{
    $parEtat = connecter()->query('SELECT etat, COUNT(*) FROM equipements GROUP BY etat')->fetchAll(PDO::FETCH_KEY_PAIR);
    vue('accueil', ['parEtat' => $parEtat], 'Accueil');
}

function action_liste(): void
{
    $q = trim($_GET['q'] ?? '');
    $requete = connecter()->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
    $requete->execute(['%' . $q . '%']);
    vue('liste', ['q' => $q, 'equipements' => $requete->fetchAll()], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();
    $requete = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $requete->execute([$id]);
    $equipement = $requete->fetch();
    if (!$equipement) {
        erreur(404, 'Équipement introuvable.');
    }

    $requete = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $requete->execute([$id]);
    vue('detail', ['equipement' => $equipement, 'prets' => $requete->fetchAll()], $equipement['reference']);
}

function action_formulaire(): void
{
    $saisie = [
        'emprunteur'  => '',
        'email'       => '',
        'equipement'  => (int) ($_GET['equipement'] ?? 0),
        'date_sortie' => '',
        'date_retour' => '',
        'remarques'   => '',
    ];
    afficher_formulaire($saisie, []);
}

function action_enregistrer(): void
{
    $pdo = connecter();
    $saisie = [
        'emprunteur'  => trim($_POST['emprunteur'] ?? ''),
        'email'       => trim($_POST['email'] ?? ''),
        'equipement'  => (int) ($_POST['equipement'] ?? 0),
        'date_sortie' => $_POST['date_sortie'] ?? '',
        'date_retour' => $_POST['date_retour'] ?? '',
        'remarques'   => trim($_POST['remarques'] ?? ''),
    ];

    $erreurs = [];
    if ($saisie['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($saisie['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if (!date_create_from_format('Y-m-d', $saisie['date_sortie']) || !date_create_from_format('Y-m-d', $saisie['date_retour'])) {
        $erreurs[] = 'Les deux dates sont obligatoires.';
    } elseif ($saisie['date_retour'] < $saisie['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas être avant la date de sortie.';
    }

    $requete = $pdo->prepare('SELECT etat FROM equipements WHERE id = ?');
    $requete->execute([$saisie['equipement']]);
    if ($requete->fetchColumn() !== 'Disponible') {
        $erreurs[] = "Cet équipement n'est pas disponible.";
    }

    if ($erreurs) {
        afficher_formulaire($saisie, $erreurs);
        return;
    }

    $pdo->beginTransaction();
    $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                   VALUES (?, ?, ?, ?, ?, ?)')
        ->execute([$saisie['equipement'], $saisie['emprunteur'], $saisie['email'],
                   $saisie['date_sortie'], $saisie['date_retour'], $saisie['remarques'] ?: null]);
    $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?")
        ->execute([$saisie['equipement']]);
    $pdo->commit();

    rediriger('/equipements/' . $saisie['equipement']);
}

function action_retour(int $id): void
{
    $pdo = connecter();
    $requete = $pdo->prepare('SELECT * FROM prets WHERE id = ?');
    $requete->execute([$id]);
    $pret = $requete->fetch();
    if (!$pret) {
        erreur(404, 'Prêt introuvable.');
    }
    if ($pret['date_retour_effective'] !== null) {
        erreur(409, 'Ce prêt a déjà été rendu.');
    }

    $pdo->beginTransaction();
    $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?')
        ->execute([date('Y-m-d'), $id]);
    $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?")
        ->execute([$pret['equipement_id']]);
    $pdo->commit();

    rediriger('/equipements/' . $pret['equipement_id']);
}

function afficher_formulaire(array $saisie, array $erreurs): void
{
    $disponibles = connecter()->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
    vue('formulaire', ['saisie' => $saisie, 'erreurs' => $erreurs, 'disponibles' => $disponibles], 'Nouveau prêt');
}
