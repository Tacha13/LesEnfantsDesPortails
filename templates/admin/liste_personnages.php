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
<h1 class="titleListPerso">Administration des personnages</h1>

<div class="return-admin">
    <a class="returnAdmin" href="/?page=personnage_create">Créer un personnage</a>
</div>

<section>

    <div class=" table-responsive table-stat table-perso">
<table class="table align-middle table-striped table-grey table-hover table-sm table-admin">
        <caption></caption>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th colspan="3" class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>

    <?php foreach ($listPersonnages as $listPersonnage): ?>
        <tr>
            <td><?= htmlspecialchars($listPersonnage['nom_perso'] ?? '') ?></td>
            <td><?= htmlspecialchars($listPersonnage['prenom_perso'] ?? '') ?></td>
            <td><a href="/?page=fiche_personnage&id_perso=<?= ($listPersonnage['id_perso'])?>" class="admin-action-perso">Voir</a></td>
            <td><a href="/?page=perso_update&id_perso=<?= ($listPersonnage['id_perso'])?>" class="admin-action-perso">Modifier</a></td>
                <td class="admin-delete-personnage">
                    <form action="/?page=delete_confirm" method="POST">
                        <input name="id" type="hidden" value="<?=  $listPersonnage['id_perso'] ?>">
                        <input name="entity" type="hidden" value="personnage">
                        <input type="submit" value="Supprimer">
                    </form>
                </td>

        </tr>
    <?php endforeach ?>
        
    </tbody>
</table>
</div>
    <div class="return-admin">
        <a href="/?page=admin" class="returnAdmin">Retour à la page administration</a>
    </div>
</section>

    


</main>
<!--Contenu du footer-->
<?php
    require __DIR__ . '/../partials/footer.php';
?>
</body>
</html>
