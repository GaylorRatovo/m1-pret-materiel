    <h2>Prêts en retard</h2>
    <?php if (!$prets): ?>
      <p>Aucun prêt en retard.</p>
    <?php else: ?>
      <div class="table-responsive">
      <table class="table table-striped table-hover">
        <thead>
          <tr>
            <th>Équipement</th><th>Emprunteur</th><th>Sorti le</th><th>Retour prévu le</th><th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($prets as $pret): ?>
            <tr>
              <td><?= e($pret['reference'] . ' · ' . $pret['designation']) ?></td>
              <td><?= e($pret['emprunteur']) ?> (<?= e($pret['email']) ?>)</td>
              <td><?= e($pret['date_sortie']) ?></td>
              <td><span class="badge text-bg-danger"><?= e($pret['date_retour_prevue']) ?></span></td>
              <td><a class="btn btn-sm btn-outline-primary" href="<?= url('/equipements/' . (int) $pret['equipement_id']) ?>">Voir</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      </div>
    <?php endif; ?>
