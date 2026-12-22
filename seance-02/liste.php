<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();

// Couleur de la pastille selon l'état
$couleurs = ['Disponible' => 'success', 'Prêté' => 'warning', 'En panne' => 'danger'];

$titre = 'Équipements';
$page = 'liste.php';
require __DIR__ . '/inc/header.php';
?>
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
        <?php foreach ($equipements as $eq): ?>
          <tr>
            <td><?= e($eq['reference']) ?></td>
            <td><?= e($eq['designation']) ?></td>
            <td><span class="badge text-bg-<?= $couleurs[$eq['etat']] ?>"><?= e($eq['etat']) ?></span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$equipements): ?>
          <tr><td colspan="4">Aucun équipement</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
    </div>
  </main>
<?php require __DIR__ . '/inc/footer.php'; ?>
