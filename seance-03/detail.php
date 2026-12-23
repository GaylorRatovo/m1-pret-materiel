<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$requete = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
$requete->execute([(int) ($_GET['id'] ?? 0)]);
$equipement = $requete->fetch();

if (!$equipement) {
    http_response_code(404);
} else {
    // Historique, le plus récent en premier
    $requete = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $requete->execute([$equipement['id']]);
    $prets = $requete->fetchAll();
}

$couleurs = ['Disponible' => 'success', 'Prêté' => 'warning', 'En panne' => 'danger'];

$titre = $equipement ? $equipement['reference'] : 'Introuvable';
$page = 'detail.php';
require __DIR__ . '/inc/header.php';
?>
  <main class="container my-4">
    <a href="liste.php">← Retour à la liste</a>

    <?php if (!$equipement): ?>
      <div class="alert alert-danger my-3">Équipement introuvable.</div>
    <?php else: ?>
      <div class="card my-3">
        <div class="card-body">
          <div class="d-flex justify-content-between">
            <h2 class="card-title"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h2>
            <span class="badge text-bg-<?= $couleurs[$equipement['etat']] ?> align-self-start"><?= e($equipement['etat']) ?></span>
          </div>
          <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a class="btn btn-primary" href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>">Emprunter</a>
          <?php endif; ?>
        </div>
      </div>

      <h3>Historique des prêts</h3>
      <?php if (!$prets): ?>
        <p>Aucun prêt pour cet équipement.</p>
      <?php else: ?>
        <ul>
          <?php foreach ($prets as $pret): ?>
            <li>
              <?= e($pret['emprunteur']) ?> · sorti le <?= e($pret['date_sortie']) ?>, retour prévu le <?= e($pret['date_retour_prevue']) ?>
              <?php if ($pret['date_retour_effective']): ?>
                · rendu le <?= e($pret['date_retour_effective']) ?>
              <?php else: ?>
                · <strong>en cours</strong>
              <?php endif; ?>
              <?php if ($pret['remarques']): ?>
                <br><small class="text-body-secondary"><?= e($pret['remarques']) ?></small>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    <?php endif; ?>
  </main>
<?php require __DIR__ . '/inc/footer.php'; ?>
