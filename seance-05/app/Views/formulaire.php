    <h2>Nouveau prêt</h2>

    <?php if ($erreurs): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="<?= url('/prets/nouveau') ?>" method="post">

        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" id="emprunteur" name="emprunteur" class="form-control mb-3" value="<?= e($saisie['emprunteur']) ?>" required>

        <label for="email" class="form-label">E-mail</label>
        <input type="email" id="email" name="email" class="form-control mb-3" value="<?= e($saisie['email']) ?>" required>

        <label for="equipement" class="form-label">Équipement</label>
        <select id="equipement" name="equipement" class="form-select mb-3">
          <?php foreach ($disponibles as $eq): ?>
            <option value="<?= (int) $eq['id'] ?>" <?= (int) $eq['id'] === $saisie['equipement'] ? 'selected' : '' ?>>
              <?= e($eq['reference'] . ' · ' . $eq['designation']) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <div class="row">
          <div class="col-md-6">
            <label for="date_sortie" class="form-label">Date de sortie</label>
            <input type="date" id="date_sortie" name="date_sortie" class="form-control mb-3" value="<?= e($saisie['date_sortie']) ?>" required>
          </div>
          <div class="col-md-6">
            <label for="date_retour" class="form-label">Retour prévu</label>
            <input type="date" id="date_retour" name="date_retour" class="form-control mb-3" value="<?= e($saisie['date_retour']) ?>" required>
          </div>
        </div>

        <label for="remarques" class="form-label">Remarques</label>
        <textarea id="remarques" name="remarques" rows="3" class="form-control mb-3"><?= e($saisie['remarques']) ?></textarea>

        <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
    </form>
