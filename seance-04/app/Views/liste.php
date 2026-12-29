<form method="GET">
  <label for="q">Search</label>
  <input id="q" name="q" value=<?= $q ?>>
</form>

<h2>Équipements</h2>
<table class="table table-hover">
  <thead>
    <tr>
      <th>Référence</th>
      <th>Désignation</th>
      <th>État</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($equipements as $eq): ?>
      <tr>
        <td class="d-flex flex-row">
          <p class="z-1"><?= e($eq['reference']) ?></p>
          <?php
          if ($eq['etat'] == 'Disponible') {
            echo '<div class="pastille bg-success"></div>';
          }
          if ($eq['etat'] == 'Prêté') {
            echo '<div class="pastille bg-warning"></div>';
          }
          if ($eq['etat'] == 'En panne') {
            echo '<div class="pastille bg-danger"></div>';
          }
          ?>
        </td>
        <td><?= e($eq['designation']) ?></td>
        <td><?= e($eq['etat']) ?></td>
        <td><a class="btn btn-sm btn-outline-primary" href="/equipements/<?= (int) $eq['id'] ?>">Voir</a></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php
if (count($equipements) == 0) {
  echo '<h2 class="text-center">Aucun équipement</h2>';
}
?>