<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
// Nombre d'équipements par état, en une seule requête de regroupement
$parEtat = $pdo->query('SELECT etat, COUNT(*) FROM equipements GROUP BY etat')->fetchAll(PDO::FETCH_KEY_PAIR);

$couleurs = ['Disponible' => 'success', 'Prêté' => 'warning', 'En panne' => 'danger'];

$titre = 'Accueil';
$page = 'index.php';
require __DIR__ . '/inc/header.php';
?>
  <main class="container my-4">
    <h2>Accueil</h2>
    <div class="row g-3 mb-4">
      <?php foreach ($couleurs as $etat => $couleur): ?>
        <div class="col-md-4">
          <div class="card text-bg-<?= $couleur ?>">
            <div class="card-body">
              <p class="card-text fs-2 fw-bold mb-0"><?= $parEtat[$etat] ?? 0 ?></p>
              <p class="card-text"><?= e($etat) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <p>Consultez les équipements disponibles ou enregistrez un nouveau prêt.</p>
    <a class="btn btn-primary" href="liste.php">Voir les équipements</a>
  </main>
<?php require __DIR__ . '/inc/footer.php'; ?>
