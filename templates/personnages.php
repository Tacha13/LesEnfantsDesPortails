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
    <div class="form-perso">
        <!--action retirée du form pour contrôle W3C en attendant action="" -->
        <form method="GET">
            <label for="searchPerson" class="visually-hidden">Rechercher un personnage</label>
            <input type="search" name="searchPerso" id="searchPerson" placeholder="Rechercher un personnage ...">
            <button type="submit"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><span class="visually-hidden">Rechercher</span></button>
            
        </form>
    </div>
</section>

<section class="liste-personnages">
    <?php foreach ($persos as $perso): ?>
    <article class="personnages">
        <img src="/images/Clara.webp" alt="Portrait de <?= htmlspecialchars($perso['prenom_perso'] ?? '') ?>" width="132" height="160">
        <h2 class="title-cardPerso"><?= htmlspecialchars($perso['nom_perso'] ?? '') ?></h2>
        <p class="mb-0"><?= htmlspecialchars($perso['prenom_perso'] ?? '') ?></p>
        <a href="/?page=fiche_personnage&id_perso=<?= htmlspecialchars($perso['id_perso'] ?? '')?>">Voir la fiche</a>
    </article>
    <?php endforeach ?>
</section>

</main>
<!--Contenu du footer-->
<?php
    require __DIR__ . '/partials/footer.php';
?>
</body>
</html>
