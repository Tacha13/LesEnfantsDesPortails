<!-- Page Fiche Personnage -->

<?php
/** @var array $perso */
?>
<!--Contenu du head-->
<?php
    $title = "Personnage";
    require __DIR__ . '/partials/head.php';
?>

<body>
<!--Contenu du header-->
<?php
    require __DIR__ . '/partials/header.php';
?>

<main>
<section class="fiche-personnage">
    <h1 class="title-perso"><?= htmlspecialchars($perso['prenom_perso'] ?? '') ?> <?= htmlspecialchars($perso['nom_perso'] ?? '') ?></h1>

    <article class="perso">
        <img src="/images/Clara.webp" alt="Portrait de <?= htmlspecialchars($perso['prenom_perso'] ?? '') ?>" width="260" height="290">
        <div class="fiche-inner">
            <div>
                <p class="perso-role">Rôle</p>
                <p class="role-inner"><?= htmlspecialchars($perso['role_perso'] ?? '') ?></p>
            </div>
            <div>
                <p class="perso-age">Âge</p>
                <p class="age-inner"><?= htmlspecialchars($perso['age_perso'] ?? '') ?></p>
            </div>
        </div>
        <div class="perso-tome">
            <p class="perso-apparait">Apparaît dans</p>
            <p class="tome mb-0">Tome 1</p>
        </div>
    </article>

    <blockquote class="perso-citation">
        <p class="mb-0"><?= htmlspecialchars($perso['citation_perso'] ?? '') ?></p>
    </blockquote>
    <div>
        <p>galerie à venir</p>
    </div>
</section>
<section>

        <h2>Présentation</h2>
        <p><?= htmlspecialchars($perso['presentation_perso'] ?? '') ?></p>
</section>
    


</main>
<!--Contenu du footer-->
<?php
    require __DIR__ . '/partials/footer.php';
?>
</body>
</html>
