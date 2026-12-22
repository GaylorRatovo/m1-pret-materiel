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
            <a class="nav-link active" aria-current="page" href="#">Nouveau prêt</a>
        </div>
        <button id="theme-toggle" class="btn btn-outline-light btn-sm ms-auto" type="button">Thème sombre</button>
      </div>
    </nav>
  </header>

  <main class="container my-4">
        <h2>Nouveau prêt</h2>
    <form action="#" method="post">

        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" id="emprunteur" name="emprunteur" class="form-control mb-3" required>

        <label for="email" class="form-label">E-mail</label>
        <input type="email" id="email" name="email" class="form-control mb-3" required>

        <label for="equipement" class="form-label">Équipement</label>
        <select id="equipement" name="equipement" class="form-select mb-3">
            <option value="VP-001">Vidéoprojecteur</option>
            <option value="VP-002">Téléviseur</option>
            <option value="VP-003">Casque Bluetooth</option>
            <option value="VP-004">VMicrophone</option>
        </select>

        <div class="row">
          <div class="col-md-6">
            <label for="date_sortie" class="form-label">Date de sortie</label>
            <input type="date" id="date_sortie" name="date_sortie" class="form-control mb-3" required>
          </div>
          <div class="col-md-6">
            <label for="date_retour" class="form-label">Retour prévu</label>
            <input type="date" id="date_retour" name="date_retour" class="form-control mb-3" required>
          </div>
        </div>

        <label for="remarques" class="form-label">Remarques</label>
        <textarea id="remarques" name="remarques" rows="3" class="form-control mb-3"></textarea>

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