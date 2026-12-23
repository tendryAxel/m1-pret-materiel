<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Équipements | <?= $titre ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
</head>

<body>
    <?php
    $style_current = "border border-2 border-primary rounded-5";
    ?>
    <header class="d-inline-flex w-100 justify-content-around">
        <h1>Prêt de matériel</h1>
        <button class="navbar-toggler d-block d-md-none" data-bs-toggle="collapse"
            data-bs-target="#nav-links">☰</button>

        <div class="collapse" id="nav-links">
            <li class="d-flex flex-column h-25 justify-content-around">
                <a href="/" class="<?= $_SERVER['REQUEST_URI'] == "/" ? $style_current : "" ?>">Accueil</a>
                <a href="/equipements"
                    class="<?= str_contains($_SERVER['REQUEST_URI'], "/equipements") ? $style_current : "" ?>">Équipements</a>
                <a href="/prets/nouveau"
                    class="<?= str_contains($_SERVER['REQUEST_URI'], "/prets/nouveau") ? $style_current : "" ?>">Nouveau
                    prêt</a>
            </li>
        </div>
        <li class="d-none d-md-inline-flex w-75 justify-content-around align-items-center">
            <a href="/" class="<?= $_SERVER['REQUEST_URI'] == "/" ? $style_current : "" ?>">Accueil</a>
            <a href="/equipements"
                class="<?= str_contains($_SERVER['REQUEST_URI'], "/equipements") ? $style_current : "" ?>">Équipements</a>
            <a href="/prets/nouveau"
                class="<?= str_contains($_SERVER['REQUEST_URI'], "/prets/nouveau") ? $style_current : "" ?>">Nouveau
                prêt</a>
        </li>
        <button id="theme" class="btn">☀️</button>
    </header>

    <main class="my-5">
        <?= $contenu ?>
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