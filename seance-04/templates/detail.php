    <a href="<?= url('/equipements') ?>">← Retour à la liste</a>

    <div class="card my-3">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <h2 class="card-title"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h2>
          <span class="badge text-bg-<?= classe_etat($equipement['etat']) ?> align-self-start"><?= e($equipement['etat']) ?></span>
        </div>
        <?php if ($equipement['etat'] === 'Disponible'): ?>
          <a class="btn btn-primary" href="<?= url('/prets/nouveau', ['equipement' => (int) $equipement['id']]) ?>">Emprunter</a>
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
              <form class="d-inline" action="<?= url('/prets/' . (int) $pret['id'] . '/retour') ?>" method="post">
                <button type="submit" class="btn btn-sm btn-outline-success ms-2">Marquer comme rendu</button>
              </form>
            <?php endif; ?>
            <?php if ($pret['remarques']): ?>
              <br><small class="text-body-secondary"><?= e($pret['remarques']) ?></small>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
