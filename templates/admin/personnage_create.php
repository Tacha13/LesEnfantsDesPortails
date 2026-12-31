<!--Page de création des personnages-->

<?php
/** @var array $perso */
?>

<!--Contenu du head-->
<?php
    $title = "Création personnage";
    require __DIR__ . '/../partials/head.php';
?>

<body>
<!--Contenu du header-->
<?php
    require __DIR__ . '/../partials/header.php';
?>

<main>
<h1 class="titleCreationPerso">Création d'un personnage</h1>

<form action="/?page=personnage_create" method="POST">

<section class="fiche-personnage">
    
    <article class="fiche">
        <img src="/images/Clara.webp" alt="Portrait du nouveau personnage" width="260" height="290">
            <div class="fiche-bloc">

                <div class="fiche-inner perso-form">
                    <div>
                        <label for="namePerso" class="fiche-label">Nom</label>
                        <input type="text" id="namePerso" name="nom_perso" maxlength="250" value="">
                    </div>
                    <div>
                        <label for="firstnamePerso" class="fiche-label">Prénom</label>
                        <input type="text" id="firstnamePerso" name="prenom_perso" maxlength="250" value="" required>
                    </div>
                    <div>
                        <label for="rolePerso" class="fiche-label">Rôle</label>
                        <input type="text" id="rolePerso" name="role_perso" maxlength="250" value="" required>
                    </div>
                    <div>
                        <label for="lienPerso" class="fiche-label">Lien</label>
                        <input type="text" id="lienPerso" name="lien_perso" maxlength="150" value="">
                    </div>
                    <div>
                        <label for="agePerso" class="fiche-label">Âge</label>
                        <input type="number" min="1" id="agePerso" name="age_perso" value="">
                    </div>
                    <div>
                        <label for="groupePerso" class="fiche-label">Groupe</label>
                        <select name="groupe_perso" id="groupePerso">
                        <option value="">Aucun Groupe</option>
                        <option value="La bande">La bande</option>
                        <option value="Les familles">Les familles</option>
                        <option value="Les alliés">Les alliés</option>
                        <option value="Les antagonistes">Les antagonistes</option>
                        <option value="Les autres personnages">Les autres personnages</option>
                        </select>
                    </div>
                </div>
                        

                <div class="fiche-bloc-tome">
                    <p class="fiche-label">Apparaît dans</p>
                    <p class="fiche-tome mb-0">Tome 1</p>
                </div>

                
            <blockquote class="fiche-citation perso-form">
                <label for="citationPerso" class="fiche-label">Citation</label>
                <textarea class="perso-textarea" rows="4" name="citation_perso" id="citationPerso" maxlength="250"></textarea>
            </blockquote>
        </div>

    </article>

        
</section>
<section class="fiche-bloc-presentation">
        <h2 class="title-presentation">Présentation</h2>
        <textarea class="perso-textarea" rows="12" name="presentation_perso" id="presentationPerso"></textarea>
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
