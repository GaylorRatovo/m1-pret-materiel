<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>VP-001 | Prêt de matériel</title>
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
            <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
        </div>
        <button id="theme-toggle" class="btn btn-outline-light btn-sm ms-auto" type="button">Thème sombre</button>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <a href="liste.php">← Retour à la liste</a>

    <div class="card my-3">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <h2 class="card-title">VP-001 · Vidéoprojecteur</h2>
          <span class="badge text-bg-success align-self-start">Disponible</span>
        </div>
        <p class="card-text">Salle B12 · acheté en 2023</p>
        <a class="btn btn-primary" href="formulaire.php">Emprunter</a>
      </div>
    </div>

    <h3>Historique des prêts</h3>
    <ul>
      <li>Rakoto · 12/11 → 14/11</li>
      <li>Rasoa · 03/11 → 05/11</li>
    </ul>
  </main>

  <footer class="text-center text-body-secondary border-top py-3">
    <p>© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</body>
</html>
