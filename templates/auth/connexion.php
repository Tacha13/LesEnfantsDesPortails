<!--Page de connexion-->
<!--Contenu du head-->
<?php
    $title = "Connexion";
    require __DIR__ . '/../partials/head.php';
?>

<body>
<!--Contenu du header-->
<?php
    require __DIR__ . '/../partials/header.php';
?>

<main>

<section>

    <?php if (isset($_SESSION['erreurActif'])) { ?>
        <div class="flashMessage erreurActif">
        <p> <?=  htmlspecialchars($_SESSION['erreurActif']) ?> </p>
        </div>
        <?php unset($_SESSION['erreurActif']);
        }?>

    <?php if (isset($_SESSION['erreurCompte'])) { ?>
        <div class="flashMessage erreurCompte">
        <p> <?=  htmlspecialchars($_SESSION['erreurCompte']) ?> </p>
        </div>
        <?php unset($_SESSION['erreurCompte']);
        }?>


    <div class="col connexion-form">
        <form action="/?page=connexion" method="POST">
            <div class="connexion-inner">
                <h1 class="legend-title">Connexion</h1>
                <div>
                    <label for="EmailInput">Email</label>
                    <input id="EmailInput" name="email" type="email" required>
                </div>
                <div>
                    <label for="PasswordInput">Mot de passe</label>
                    <input id="PasswordInput" name="password" type="password" minlength="10" required>
                </div>
                <div class="forgotten-password">
                    <a class="forgotten-password-link" href="/?page=password_forget">Mot de passe oublié ?</a>
                </div>
                <div class="bouton-valider">
                    <button class="btn-valider" type="submit">Se connecter</button>
                </div>
            </div> 
        </form>
    </div>
</section>
    


</main>
<!--Contenu du footer-->
<?php
    require __DIR__ . '/../partials/footer.php';
?>
</body>
</html>
