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

  if (array_key_exists('QUERY_STRING', $_SERVER)) {
    $query_string = $_SERVER['QUERY_STRING'];
    parse_str($query_string, $query_params);
    if (array_key_exists('equipement', $query_params)) {
      $statement = $pdo->prepare('SELECT * FROM equipements WHERE etat = \'Disponible\' AND id = ?;');
      $statement->execute([$query_params['equipement']]);
      $equipements = $statement->fetchAll();
    }
  }

  if (count($equipements) == 0) {
    $equipements = $pdo->query('SELECT * FROM equipements WHERE etat = \'Disponible\';')->fetchAll();
  }
  
  ?>
</head>
<body>
  <?php include "inc/header.php"?>

  <main class="my-5">

    <h2 class="text-center">Nouveau prêt</h2>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $name = htmlspecialchars($_POST['name']);
      $email = htmlspecialchars($_POST['email']);
      $equipement = htmlspecialchars($_POST['equipement']);
      $date_sortie = htmlspecialchars($_POST['date_sortie']);
      $date_retour = htmlspecialchars($_POST['date_retour']);
      $remarques = htmlspecialchars($_POST['remarques']);

      $exceptions = [];

      if ($name == '') {
        array_push($exceptions, 'Le nom doit être présent');
      }

      if (!str_contains($email, '@')) {
        array_push($exceptions, 'Le nom doit être présent');
      }

      $statement = $pdo->prepare('SELECT * FROM equipements WHERE id = ?;');
      $statement->execute([$equipement]);
      $fetched = $statement->fetch();
      if ($fetched === null) {
        array_push($exceptions, sprintf("equipement %s doesnt exist", $equipement));
      } else {
        $etat = $fetched["etat"];
        if ($etat != 'Disponible') {
          array_push($exceptions, sprintf("equipement %s is %s", $equipement, $etat));
        }
      }

      if ($date_sortie == '') {
        array_push($exceptions, 'La date_sortie doit être présente');
      }

      if ($date_retour == '') {
        array_push($exceptions, 'La date_retour doit être présente');
      }

      $date_sortie_obj = new DateTime($date_sortie);
      $date_retour_obj = new DateTime($date_retour);

      if ($date_retour_obj <= $date_sortie_obj) {
        array_push($exceptions, 'La date de retour doit être antérieur a la date de sortie');
      }

      if (count($exceptions) > 0) {
        print_r($exceptions);
      } else {
        $statement = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?);');
        $statement->execute([$equipement, $name, $email, $date_sortie, $date_retour, $remarques]);
        $statement = $pdo->prepare('UPDATE equipements SET etat = \'Prêté\' WHERE id = ?;');
        $statement->execute([$equipement]);

        header("Location: liste.php");
        exit();
      }
    }
    ?>

    <form action="#" method="post" class="d-flex flex-column w-100 m-auto">

        <label for="emprunteur">Nom de l'emprunteur</label>
        <input type="text" id="emprunteur" name="name" required value=<?= $name?>>

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" required value=<?= $email?>>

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
                <input type="datetime-local" id="date_sortie" name="date_sortie" required value=<?= $date_sortie?>>
            </div>

            <div class="d-flex flex-column w-100">
                <label for="date_retour">Retour prévu</label>
                <input type="date" id="date_retour" name="date_retour" required  value=<?= $date_retour?>>
            </div>
        </div>

        <label for="remarques">Remarques</label>
        <textarea id="remarques" name="remarques" rows="3" value=<?= $remarques?>></textarea>

        <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
    </form>


  </main>

  <?php include "inc/footer.php"?>
</body>
</html>
