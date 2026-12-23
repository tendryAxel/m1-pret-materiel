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

  $etat = $pdo->query('SELECT etat, COUNT(*) as count FROM equipements GROUP BY etat')->fetchAll();
  ?>
</head>
<body>
  <?php include "inc/header.php"?>

  <main class="m-5">
    <h2>Nombre d'equipement par etat</h2>

    <table class="table table-hover">
      <thead>
        <tr>
          <th>Etat</th><th>Count</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($etat as $c): ?>
            <td><?= e($c['etat']) ?></td>
            <td><?= e($c['count']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>

  <?php include "inc/footer.php"?>
</body>
</html>
