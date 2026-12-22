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
    $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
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

  <main class="m-5">
    <h2>Équipements</h2>
    <table class="table table-hover">
      <thead>email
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
