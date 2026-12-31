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

                <div class="fiche-inner perso-form">
                    <div>
                        <label for="namePerso" class="fiche-label">Nom</label>
                        <input type="text" id="namePerso" name="nom_perso" maxlength="250" value="<?= htmlspecialchars($perso['nom_perso'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="firstnamePerso" class="fiche-label">Prénom</label>
                        <input type="text" id="firstnamePerso" name="prenom_perso" maxlength="250" value="<?= htmlspecialchars($perso['prenom_perso'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="rolePerso" class="fiche-label">Rôle</label>
                        <input type="text" id="rolePerso" name="role_perso" maxlength="250" value="<?= htmlspecialchars($perso['role_perso'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="lienPerso" class="fiche-label">Lien</label>
                        <input type="text" id="lienPerso" name="lien_perso" maxlength="250" value="<?= htmlspecialchars($perso['lien_perso'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="agePerso" class="fiche-label">Âge</label>
                        <input type="number" min="1" id="agePerso" name="age_perso" value="<?= htmlspecialchars($perso['age_perso'] ?? '') ?>">
                    </div>
                    <div>
                        <label for="groupePerso" class="fiche-label">Groupe</label>
                        <select name="groupe_perso" id="groupePerso">
                        <option value="">Aucun Groupe</option>
                        <option value="La bande"
                        <?= ($perso['groupe_perso']) === 'La bande' ? 'selected' : '' ?>
                        >La bande</option>
                        <option value="Les familles"
                        <?= ($perso['groupe_perso']) === 'Les familles' ? 'selected' : '' ?>
                        >Les familles</option>
                        <option value="Les alliés"
                        <?= ($perso['groupe_perso']) === 'Les alliés' ? 'selected' : '' ?>
                        >Les alliés</option>
                        <option value="Les antagonistes"
                        <?= ($perso['groupe_perso']) === 'Les antagonistes' ? 'selected' : '' ?>
                        >Les antagonistes</option>
                        <option value="Les autres personnages"
                        <?= ($perso['groupe_perso']) === 'Les autres personnages' ? 'selected' : '' ?>
                        >Les autres personnages</option>
                        </select>
                    </div>
                </div>
                        

                <div class="fiche-bloc-tome">
                    <p class="fiche-label">Apparaît dans</p>
                    <p class="fiche-tome mb-0">Tome 1</p>
                </div>

                
            <?php if ($perso['citation_perso'] !== null): ?>
            <blockquote class="fiche-citation perso-form">
                <label for="citationPerso" class="fiche-label">Citation</label>
                <textarea class="perso-textarea" rows="4" name="citation_perso" id="citationPerso" maxlength="250"><?= htmlspecialchars($perso['citation_perso'] ?? '') ?></textarea>
            </blockquote>
            <?php endif ?>
        </div>

    </article>

        
</section>
<section class="fiche-bloc-presentation">
        <h2 class="title-presentation">Présentation</h2>
        <textarea class="perso-textarea" rows="12" name="presentation_perso" id="presentationPerso"><?= htmlspecialchars($perso['presentation_perso'] ?? '') ?></textarea>
        <div class="fiche-bloc-spoiler">
            <p class="fiche-spoiler">Sans spoiler</p>
        </div>
</section>


<div class="save">
    <button>Enregistrer</button>
</div>

<div class="return-admin">
    <a class="returnAdmin" href="/?page=liste_personnages">Retour à la liste des personnages</a>
</div>
 

</form>
</main>
<!--Contenu du footer-->
<?php
    require __DIR__ . '/../partials/footer.php';
?>
</body>
</html>
