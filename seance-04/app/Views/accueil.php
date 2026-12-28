    <h2>Accueil</h2>
    <div class="row g-3 mb-4">
      <?php foreach (['Disponible', 'Prêté', 'En panne'] as $etat): ?>
        <div class="col-md-4">
          <div class="card text-bg-<?= classe_etat($etat) ?>">
            <div class="card-body">
              <p class="card-text fs-2 fw-bold mb-0"><?= (int) ($parEtat[$etat] ?? 0) ?></p>
              <p class="card-text"><?= e($etat) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <p>Consultez les équipements disponibles ou enregistrez un nouveau prêt.</p>
    <a class="btn btn-primary" href="<?= url('/equipements') ?>">Voir les équipements</a>
