    <h2>Équipements</h2>
    <form class="d-flex gap-2 mb-3" action="<?= url('/equipements') ?>" method="get">
      <input type="search" name="q" class="form-control" placeholder="Rechercher une désignation" value="<?= e($q) ?>">
      <button type="submit" class="btn btn-outline-primary">Rechercher</button>
    </form>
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
            <td><span class="badge text-bg-<?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="<?= url('/equipements/' . (int) $eq['id']) ?>">Voir</a></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$equipements): ?>
          <tr><td colspan="4">Aucun équipement</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
    </div>
