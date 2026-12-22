<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> | Prêt de matériel</title>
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
          <?php foreach (['index.php' => 'Accueil', 'liste.php' => 'Équipements', 'formulaire.php' => 'Nouveau prêt'] as $fichier => $texte): ?>
            <a class="nav-link <?= $fichier === $page ? 'active' : '' ?>" href="<?= $fichier ?>" <?= $fichier === $page ? 'aria-current="page"' : '' ?>><?= $texte ?></a>
          <?php endforeach; ?>
        </div>
        <button id="theme-toggle" class="btn btn-outline-light btn-sm ms-auto" type="button">Thème sombre</button>
      </div>
    </nav>
  </header>

