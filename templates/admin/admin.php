<!--Page d'administration-->
<!--Contenu du head-->
<?php
    $title = "Page administrateur";
    require __DIR__ . '/../partials/head.php';
?>

<body>
<!--Contenu du header-->
<?php
    require __DIR__ . '/../partials/header.php';
?>

<main>
<h1 class="titleAdmin">Page administrateur</h1>

<p>Bonjour <?=htmlspecialchars($_SESSION['user_prenom'] ?? '')?></p>

<a href="/?page=deconnexion">Déconnexion</a>
    


</main>
<!--Contenu du footer-->
<?php
    require __DIR__ . '/../partials/footer.php';
?>
</body>
</html>
