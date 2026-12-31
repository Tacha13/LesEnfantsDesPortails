<!-- Page Fiche Personnage -->

<?php
/** @var array $perso */
?>
<!--Contenu du head-->
<?php
    $title = htmlspecialchars($perso['prenom_perso'] ?? '') ;
    require __DIR__ . '/partials/head.php';
?>

<body>
<!--Contenu du header-->
<?php
    require __DIR__ . '/partials/header.php';
?>

<main>
<section class="fiche-personnage">
    <h1 class="title-fiche"><?= htmlspecialchars($perso['prenom_perso'] ?? '') ?> <?= htmlspecialchars($perso['nom_perso'] ?? '') ?></h1>
    <article class="fiche">
        <img src="/images/Clara.webp" alt="Portrait de <?= htmlspecialchars($perso['prenom_perso'] ?? '') ?>" width="260" height="290">
            <div class="fiche-bloc">

                <div class="fiche-inner">
                    <div>
                        <p class="fiche-label">Rôle</p>
                        <p class="fiche-value"><?= htmlspecialchars($perso['role_perso'] ?? '') ?></p>
                    </div>

                    <?php if ($perso['age_perso'] !== null): ?>
                    <div>
                        <p class="fiche-label">Âge</p>
                        <p class="fiche-value"><?= htmlspecialchars($perso['age_perso'] ?? '') ?></p>
                    </div>
                    <?php endif ?>
                </div>
                        
                <?php if ($perso['lien_perso'] !== null): ?>
                    <div class="fiche-lien">
                        <p class="fiche-label">Lien</p>
                        <p class="fiche-value"><?= htmlspecialchars($perso['lien_perso'] ?? '') ?></p>
                    </div>
                <?php endif ?>   

                <div class="fiche-bloc-tome">
                    <p class="fiche-label">Apparaît dans</p>
                    <p class="fiche-tome mb-0">Tome 1</p>
                </div>
            <?php if ($perso['citation_perso'] !== null): ?>
            <blockquote class="fiche-citation">
                <p class="mb-0"><?= htmlspecialchars($perso['citation_perso'] ?? '') ?></p>
            </blockquote>
            <?php endif ?>
        </div>

    </article>

        
</section>
<section class="fiche-bloc-presentation">
        <h2 class="title-presentation">Présentation</h2>
        <p class="fiche-presentation"><?= htmlspecialchars($perso['presentation_perso'] ?? '') ?></p>
        <div class="fiche-bloc-spoiler">
            <p class="fiche-spoiler">Sans spoiler</p>
        </div>
</section>
    
<div class="return-admin">
    <a class="returnAdmin" href="/?page=personnages">Retour à la liste des personnages</a>
</div>

</main>
<!--Contenu du footer-->
<?php
    require __DIR__ . '/partials/footer.php';
?>
</body>
</html>
