<!--Page d'administration des personnages-->

<?php
/** @var array $listPersonnages */
?>

<!--Contenu du head-->
<?php
    $title = "Gestion personnages";
    require __DIR__ . '/../partials/head.php';
?>

<body>
<!--Contenu du header-->
<?php
    require __DIR__ . '/../partials/header.php';
?>

<main>
<h1 class="titleListPerso">Page administration des personnages</h1>

<section>
    <?php foreach ($listPersonnages as $listPersonnage): ?>
    <article class="personnages">
        <h2 class="title-cardPerso"><?= htmlspecialchars($listPersonnage['prenom_perso'] ?? '') ?></h2>
        
        <?php if ($listPersonnage['nom_perso'] !== null): ?>
            <p class="mb-0"><?= htmlspecialchars($listPersonnage['nom_perso'] ?? '') ?></p>
        <?php endif ?>

    </article>
    <?php endforeach ?>
</section>

    


</main>
<!--Contenu du footer-->
<?php
    require __DIR__ . '/../partials/footer.php';
?>
</body>
</html>
