<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
  <?php
    require __DIR__ . '/inc/db.php';

    $pdo = connecter();
    $equipements = [];

    if (array_key_exists('q', $_GET)) {
      $like_condition = '%'.urldecode($_GET['q']).'%';
      $statement = $pdo->prepare("SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference");
      $statement->execute([$like_condition]);
      $equipements = $statement->fetchAll();
    } else {
      $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
    }

    $url = "liste.php"
    ?>
</head>
<body>
  <?php include "inc/header.php"?>

  <main class="m-5">
    <form method="GET">
      <label for="q">Search</label>
      <input id="q" name="q">
    </form>

    <h2>Équipements</h2>
    <table class="table table-hover">
      <thead>
        <tr>
          <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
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
            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php
      if (count($equipements) == 0) {
        echo '<h2 class="text-center">Aucun équipement</h2>';
      }
    ?>
  </main>

  <?php include "inc/footer.php"?>
</body>
</html>
