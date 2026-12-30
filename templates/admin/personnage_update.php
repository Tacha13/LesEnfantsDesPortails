<!--Page de gestion des personnages-->

<?php
/** @var array $perso */
?>

<!--Contenu du head-->
<?php
    $title = "Page gestion personnage";
    require __DIR__ . '/../partials/head.php';
?>

<body>
<!--Contenu du header-->
<?php
    require __DIR__ . '/../partials/header.php';
?>

<main>
<form action="/?page=perso_update&id_perso=<?= ($perso['id_perso'])?>" method="POST">
<h1 class="titleUpdatePerso">Modifier la fiche de <?= htmlspecialchars($perso['prenom_perso'] ?? '') ?></h1>

<section class="fiche-personnage">
    
    <article class="fiche">
        <img src="/images/Clara.webp" alt="Portrait de <?= htmlspecialchars($perso['prenom_perso'] ?? '') ?>" width="260" height="290">
            <div class="fiche-bloc">

                <div class="fiche-inner">
                    <div>
                        <label for="firstnamePerso" class="fiche-label">Prénom</label>
                        <input type="text" id="firstnamePerso" name="prenom_perso" value="<?= htmlspecialchars($perso['prenom_perso'] ?? '') ?>">
                    </div>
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

<a href="/?page=liste_personnages">Retour à la liste de spersonnages</a>
 
<div>
    <button>Enregistrer</button>
</div>

</form>
</main>
<!--Contenu du footer-->
<?php
    require __DIR__ . '/../partials/footer.php';
?>
</body>
</html>
