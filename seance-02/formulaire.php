<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$erreurs = [];

// Valeurs affichées dans le formulaire (vides au départ, ou ce qui a été saisi)
$saisie = [
    'emprunteur'  => '',
    'email'       => '',
    'equipement'  => (int) ($_GET['equipement'] ?? 0),
    'date_sortie' => '',
    'date_retour' => '',
    'remarques'   => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $saisie = [
        'emprunteur'  => trim($_POST['emprunteur'] ?? ''),
        'email'       => trim($_POST['email'] ?? ''),
        'equipement'  => (int) ($_POST['equipement'] ?? 0),
        'date_sortie' => $_POST['date_sortie'] ?? '',
        'date_retour' => $_POST['date_retour'] ?? '',
        'remarques'   => trim($_POST['remarques'] ?? ''),
    ];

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

    if (!$erreurs) {
        // Le prêt et le changement d'état sont enregistrés ensemble, ou pas du tout
        $pdo->beginTransaction();
        $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                       VALUES (?, ?, ?, ?, ?, ?)')
            ->execute([$saisie['equipement'], $saisie['emprunteur'], $saisie['email'],
                       $saisie['date_sortie'], $saisie['date_retour'], $saisie['remarques'] ?: null]);
        $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?")
            ->execute([$saisie['equipement']]);
        $pdo->commit();

        header('Location: detail.php?id=' . $saisie['equipement']);
        exit;
    }
}

$disponibles = $pdo->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
  <header>
    <h1>Prêt de matériel</h1>
    <nav class="navbar navbar-expand-lg bg-dark" data-bs-theme="dark">
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
            aria-controls="menu" aria-expanded="false" aria-label="Ouvrir le menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menu">
        <div class="navbar-nav">
            <a class="nav-link" href="index.php">Accueil</a>
            <a class="nav-link" href="liste.php">Équipements</a>
            <a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a>
        </div>
        <button id="theme-toggle" class="btn btn-outline-light btn-sm ms-auto" type="button">Thème sombre</button>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <h2>Nouveau prêt</h2>

    <?php if ($erreurs): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="formulaire.php" method="post">

        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" id="emprunteur" name="emprunteur" class="form-control mb-3" value="<?= e($saisie['emprunteur']) ?>" required>

        <label for="email" class="form-label">E-mail</label>
        <input type="email" id="email" name="email" class="form-control mb-3" value="<?= e($saisie['email']) ?>" required>

        <label for="equipement" class="form-label">Équipement</label>
        <select id="equipement" name="equipement" class="form-select mb-3">
          <?php foreach ($disponibles as $eq): ?>
            <option value="<?= (int) $eq['id'] ?>" <?= (int) $eq['id'] === $saisie['equipement'] ? 'selected' : '' ?>>
              <?= e($eq['reference'] . ' · ' . $eq['designation']) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <div class="row">
          <div class="col-md-6">
            <label for="date_sortie" class="form-label">Date de sortie</label>
            <input type="date" id="date_sortie" name="date_sortie" class="form-control mb-3" value="<?= e($saisie['date_sortie']) ?>" required>
          </div>
          <div class="col-md-6">
            <label for="date_retour" class="form-label">Retour prévu</label>
            <input type="date" id="date_retour" name="date_retour" class="form-control mb-3" value="<?= e($saisie['date_retour']) ?>" required>
          </div>
        </div>

        <label for="remarques" class="form-label">Remarques</label>
        <textarea id="remarques" name="remarques" rows="3" class="form-control mb-3"><?= e($saisie['remarques']) ?></textarea>

        <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
    </form>
  </main>
  <footer class="text-center text-body-secondary border-top py-3">
    <p>© 2026 ITUniversity</p>
  </footer>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</body>
</html>