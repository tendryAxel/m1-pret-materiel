<h2 class="text-center">Détails</h2>
<a href="/equipements"><button>&lt- Retour à la liste</button></a>
<div class="container border border-2 m-5 p-4">
    <div class="row">
        <div class="col">
            <?= $reference ?>
        </div>
        <div class="col">
            <?= $designation ?>
        </div>
        <div class="col">
            <?= $etat ?>
        </div>
    </div>
    <div class="row">
        <div class=<?= ($etat == "Disponible") ? "col" : "d-none" ?>>
            <a href=<?= "/prets/nouveau?equipement=" . $id ?>><button class="btn btn-primary">Emprunter</button></a>
        </div>
        <form class=<?= ($etat == "Prêté") ? "col" : "d-none" ?> action=<?= "/prets/".$id."/retour" ?> method="post">
            <button type="submit" class="btn btn-success">Rendre</button>
        </form>
    </div>
</div>

<ul>
    <?php foreach ($prets as $pret): ?>
        <li>
            <p><?= $pret["emprunteur"] ?> · <?= $pret["date_sortie"] ?> → <?= $pret["date_retour_effective"] ?></p>
        </li>
    <?php endforeach; ?>
</ul>