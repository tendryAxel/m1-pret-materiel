<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
</head>
<body>
  <header class="d-inline-flex w-100 justify-content-around">
    <h1>Prêt de matériel</h1>
    <button
        class="navbar-toggler d-block d-md-none"
        data-bs-toggle="collapse" data-bs-target="#nav-links">☰</button>
    
    <div class="collapse" id="nav-links">
        <li class="d-flex flex-column h-25 justify-content-around">
            <a href="index.html">Accueil</a>
            <a href="liste.html" class="border border-2 border-primary rounded-5">Équipements</a>
            <a href="formulaire.html">Nouveau prêt</a>
        </li>
    </div>
    <li class="d-none d-md-inline-flex w-75 justify-content-around align-items-center">
      <a href="index.html">Accueil</a>
      <a href="liste.html" class="border border-2 border-primary rounded-5">Équipements</a>
      <a href="formulaire.html">Nouveau prêt</a>
    </li>
    
    <button id="theme" class="btn">☀️</button>
  </header>

  <main class="m-5">
    <h2>Équipements</h2>
    <table class="table table-hover">
      <thead>
        <tr>
          <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>VP-001<div class="pastille bg-success"></div></td><td>Vidéoprojecteur</td><td>Disponible</td>
          <td><a href="#"><button class="btn btn-outline-primary btn-sm">Voir</button></a></td>
        </tr>
        <tr>
          <td>VP-002<div class="pastille bg-danger"></div></td><td>Laptop</td><td>Prêté</td>
          <td><button class="btn btn-outline-primary btn-sm">Voir</button></td>
        </tr>
        <tr>
          <td>VP-003<div class="pastille bg-warning"></div></td><td>TV</td><td>En panne</td>
          <td><button class="btn btn-outline-primary btn-sm">Voir</button></td>
        </tr>
        <tr>
          <td>VP-004<div class="pastille bg-success"></div></td><td>Moto</td><td>Disponible</td>
          <td><button class="btn btn-outline-primary btn-sm">Voir</button></td>
        </tr>
      </tbody>
    </table>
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
