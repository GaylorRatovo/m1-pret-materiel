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
            <a class="nav-link active" aria-current="page" href="liste.php">Équipements</a>
            <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
        </div>
        <button id="theme-toggle" class="btn btn-outline-light btn-sm ms-auto" type="button">Thème sombre</button>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <h2>Équipements</h2>
    <div class="table-responsive">
    <table class="table table-striped table-hover">
      <thead>
        <tr>
          <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>VP-001</td><td>Vidéoprojecteur</td><td><span class="badge text-bg-success">Disponible</span></td>
          <td><a class="btn btn-sm btn-outline-primary" href="detail.php">Voir</a></td>
        </tr>
        <tr>
          <td>VP-002</td><td>Téléviseur</td><td><span class="badge text-bg-warning">Prêté</span></td>
          <td><a class="btn btn-sm btn-outline-primary" href="detail.php">Voir</a></td>
        </tr>
        <tr>
          <td>VP-003</td><td>Casque Bluetooth</td><td><span class="badge text-bg-danger">En panne</span></td>
          <td><a class="btn btn-sm btn-outline-primary" href="detail.php">Voir</a></td>
        </tr>
        <tr>
          <td>VP-004</td><td>Microphone</td><td><span class="badge text-bg-danger">En panne</span></td>
          <td><a class="btn btn-sm btn-outline-primary" href="detail.php">Voir</a></td>
        </tr>
      </tbody>
    </table>
    </div>
</main>

  <footer class="text-center text-body-secondary border-top py-3">
    <p>© 2026 ITUniversity</p>
  </footer>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/theme.js"></script>
</body>
</html>