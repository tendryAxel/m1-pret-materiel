<h2 class="text-center">Nouveau prêt</h2>

<form action="/prets/nouveau" method="post" class="d-flex flex-column w-100 m-auto">

  <label for="emprunteur">Nom de l'emprunteur</label>
  <input type="text" id="emprunteur" name="name" required value=<?= $name ?? "" ?>>

  <label for="email">E-mail</label>
  <input type="email" id="email" name="email" required value=<?= $email ?? "" ?>>

  <label for="equipement">Équipement</label>
  <select id="equipement" name="equipement">
    <?php foreach ($equipements as $eq): ?>
      <option value=<?= $eq['id'] ?>>
        <?= $eq['designation'] ?>
      </option>
    <?php endforeach; ?>
  </select>

  <div class="d-flex flex-column flex-md-row justify-content-around">
    <div class="d-flex flex-column w-100">
      <label for="date_sortie">Date de sortie</label>
      <input type="datetime-local" id="date_sortie" name="date_sortie" required value=<?= $date_sortie ?? "" ?>>
    </div>

    <div class="d-flex flex-column w-100">
      <label for="date_retour">Retour prévu</label>
      <input type="date" id="date_retour" name="date_retour" required value=<?= $date_retour ?? "" ?>>
    </div>
  </div>

  <label for="remarques">Remarques</label>
  <textarea id="remarques" name="remarques" rows="3" value=<?= $remarques ?? "" ?>></textarea>

  <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
  <p class=<?= count($exceptions) === 0 ? "d-none" : "text-danger" ?>>Exception: <?= print_r($exceptions) ?></p>
</form>