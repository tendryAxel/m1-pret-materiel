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

    $id = null;
    if (array_key_exists('QUERY_STRING', $_SERVER)) {
        $query_string = $_SERVER['QUERY_STRING'];
        parse_str($query_string, $query_params);
        if (array_key_exists('id', $query_params)) {
            $id = $query_params['id'];
        }
    }
    
    $reference;
    $designation;
    $etat;
  ?>
</head>
<body>
  <?php include "inc/header.php"?>
  
  <main class="my-5">

    <?php
    if ($id === null) {
        printf("id is null");
        http_response_code(404);
        exit();
    }

    $statement = $pdo->prepare('SELECT * FROM equipements WHERE id = ?;');
    $statement->execute([$id]);
    $row = $statement->fetch();

    if ($row === false) {
        printf('Notfound');
        http_response_code(404);
        exit();
    } else {
        $reference = $row['reference'];
        $designation = $row['designation'];
        $etat = $row['etat'];

        $statement = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ?; ORDER BY date_sortie DESC');
        $statement->execute([$id]);
        $prets = $statement->fetchAll();
    }
    ?>
    
    <h2 class="text-center">Détails</h2>
    <a href="liste.php"><button>&lt- Retour à la liste</button></a>
    <div class="container border border-2 m-5 p-4">
        <div class="row">
            <div class="col">
                <?=$reference ?>
            </div>
            <div class="col">
                <?=$designation ?>
            </div>
            <div class="col">
                <?=$etat ?>
            </div>
        </div>
        <div class="row">
            <div class=<?= ($etat == "Disponible") ? "col" : "d-none" ?>>
                <a href=<?="formulaire.php?equipement=".$id ?>><button class="btn btn-primary">Emprunter</button></a>
            </div>
        </div>
    </div>

    <ul>
        <?php foreach ($prets as $pret): ?>
          <li>
            <p><?=$pret["emprunteur"] ?> · <?=$pret["date_sortie"] ?> → <?=$pret["date_retour_effective"] ?></p>
          </li>
        <?php endforeach; ?>
    </ul>

  </main>

  <?php include "inc/footer.php"?>
</body>
</html>
