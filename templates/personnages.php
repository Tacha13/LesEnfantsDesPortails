<!-- Page Personnages -->

<?php
/** @var array $persos */
?>

<!--Contenu du head-->
<?php
    $title = "Les personnages";
    $description = "les personnages de la saga";
    require __DIR__ . '/partials/head.php';
?>

<body>
<!--Contenu du header-->
<?php
    require __DIR__ . '/partials/header.php';
?>

<main>
    
<section class="tri-personnages">
    <h1 class="titlePersonnages">Les personnages</h1>

    <div class="filter-personnages">
        <a href="#" class="actif">Tous</a>
        <a href="#">Groupe immédiat</a>
        <a href="#">Famille</a>
        <a href="#">Secondaires</a>
        <a href="#">Collaborateurs</a>
        <a href="#">Réinitialiser</a>
    </div>
</section>

<section>
    <?php foreach ($persos as $perso): ?>
    <div class="col personnages">
        <div class="card card-perso h-100">
                <div class="perso-inner">
                    <div class="img-perso">
                        <img src="/images/Clara.webp" alt="Photo de Clara" width="132" height="160">
                    </div>
                    <div>
                        <p><?= htmlspecialchars($perso['nom_perso'] ?? '') ?></p>
                        <p><?= htmlspecialchars($perso['prenom_perso'] ?? '') ?></p>
                    </div>
                    <div>
                        <a href="#">Voir le détail</a>
                    </div>
                </div>
        </div>
    </div>
    <?php endforeach ?>

</section>

</main>
<!--Contenu du footer-->
<?php
    require __DIR__ . '/partials/footer.php';
?>
</body>
</html>
