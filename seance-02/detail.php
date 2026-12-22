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
  <header class="d-inline-flex w-100 justify-content-around">
    <h1>Prêt de matériel</h1>
    <button
        class="navbar-toggler d-block d-md-none"
        data-bs-toggle="collapse" data-bs-target="#nav-links">☰</button>
    
    <div class="collapse" id="nav-links">
        <li class="d-flex flex-column h-25 justify-content-around">
            <a href="index.php">Accueil</a>
            <a href="liste.php" class="border border-2 border-primary rounded-5">Équipements</a>
            <a href="formulaire.php">Nouveau prêt</a>
        </li>
    </div>
    <li class="d-none d-md-inline-flex w-75 justify-content-around align-items-center">
      <a href="index.php">Accueil</a>
      <a href="liste.php" class="border border-2 border-primary rounded-5">Équipements</a>
      <a href="formulaire.php">Nouveau prêt</a>
    </li>
    <button id="theme" class="btn">☀️</button>
  </header>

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

  <footer class="position-fixed bottom-0 w-100">
    <p class="text-center fw-light">© 2026 ITUniversity</p>
  </footer>

  <script>
    const setTheme = theme => document.documentElement.setAttribute('data-bs-theme', theme)
    let isDark = false
    const toggleTheme = () => {
        if (isDark) {
            isDark = false
            setTheme("light")
            return;
        }
        isDark = true
        setTheme("dark")
    }
    
    const theme_button = document.getElementById("theme")    
    theme_button.addEventListener("click", toggleTheme)
  </script>
</body>
</html>
