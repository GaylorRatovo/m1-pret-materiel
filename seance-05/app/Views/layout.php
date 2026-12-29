<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= url('/css/style.css') ?>" rel="stylesheet">
</head>
<body>
  <header>
    <h1><?= e(NOM_APPLICATION) ?></h1>
    <nav class="navbar navbar-expand-lg bg-dark" data-bs-theme="dark">
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
            aria-controls="menu" aria-expanded="false" aria-label="Ouvrir le menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menu">
        <div class="navbar-nav">
          <?php foreach (['/' => 'Accueil', '/equipements' => 'Équipements', '/prets/nouveau' => 'Nouveau prêt', '/prets/retards' => 'Retards'] as $lien => $texte): ?>
            <?php $actif = $lien === '/' ? chemin_courant() === '/' : str_starts_with(chemin_courant(), $lien); ?>
            <a class="nav-link <?= $actif ? 'active' : '' ?>" href="<?= url($lien) ?>" <?= $actif ? 'aria-current="page"' : '' ?>><?= e($texte) ?></a>
          <?php endforeach; ?>
        </div>
        <button id="theme-toggle" class="btn btn-outline-light btn-sm ms-auto" type="button">Thème sombre</button>
      </div>
    </nav>
  </header>

  <main class="container my-4">
<?= $contenu ?>
  </main>

  <footer class="text-center text-body-secondary border-top py-3">
    <p>© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= url('/js/theme.js') ?>"></script>
</body>
</html>
