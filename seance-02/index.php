<?php
require __DIR__ . '/inc/db.php';

$titre = 'Accueil';
$page = 'index.php';
require __DIR__ . '/inc/header.php';
?>
  <main class="container my-4">
    <h2>Accueil</h2>
    <p>Consultez les équipements disponibles ou enregistrez un nouveau prêt.</p>
    <a class="btn btn-primary" href="liste.php">Voir les équipements</a>
  </main>
<?php require __DIR__ . '/inc/footer.php'; ?>
