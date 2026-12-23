<?php
$style_current = "border border-2 border-primary rounded-5";
?>
<header class="d-inline-flex w-100 justify-content-around">
    <h1>Prêt de matériel</h1>
    <button
        class="navbar-toggler d-block d-md-none"
        data-bs-toggle="collapse" data-bs-target="#nav-links">☰</button>

    <div class="collapse" id="nav-links">
        <li class="d-flex flex-column h-25 justify-content-around">
            <a href="index.php" class="<?= str_contains($_SERVER['REQUEST_URI'], "/index.php") ? $style_current : "" ?>">Accueil</a>
            <a href="liste.php" class="<?= (str_contains($_SERVER['REQUEST_URI'], "/liste.php") || str_contains($_SERVER['REQUEST_URI'], "/detail.php")) ? $style_current : "" ?>">Équipements</a>
            <a href="formulaire.php" class="<?= str_contains($_SERVER['REQUEST_URI'], "/formulaire.php") ? $style_current : "" ?>">Nouveau prêt</a>
        </li>
    </div>
    <li class="d-none d-md-inline-flex w-75 justify-content-around align-items-center">
    <a href="index.php" class="<?= str_contains($_SERVER['REQUEST_URI'], "/index.php") ? $style_current : "" ?>">Accueil</a>
    <a href="liste.php" class="<?= (str_contains($_SERVER['REQUEST_URI'], "/liste.php") || str_contains($_SERVER['REQUEST_URI'], "/detail.php")) ? $style_current : "" ?>">Équipements</a>
    <a href="formulaire.php" class="<?= str_contains($_SERVER['REQUEST_URI'], "/formulaire.php") ? $style_current : "" ?>">Nouveau prêt</a>
    </li>
    <button id="theme" class="btn">☀️</button>
</header>