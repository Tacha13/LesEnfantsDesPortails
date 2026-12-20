<!--Contenu du head-->
<?php
    $title = "Accueil Les Enfants des Portails";
    $description = "Découvre Les Enfants des Portails, la saga fantastique de Yann Denieul : le tome 1, Le Pacte d'enfance, et un univers à explorer sans spoilers.";
    require __DIR__ . '/partials/head.php';
?>

<body>
<!--Contenu du header-->
<?php
    require __DIR__ . '/partials/header.php';
?>

<main>


<section class="accueil-portail">
    <div class="accueil-image">
        <picture>
            <source srcset="/images/HeroPortailDesktop.webp" media="(min-width: 576px)"> 
            <img class="img-fluid" src="/images/HeroPortailAccueil.webp" alt="Image de la bibliothèque avec un halo de lumière" width="390" height="292" fetchpriority="high">
        </picture>
    </div>   

    <h1 class="accueil-title">Oseras-tu franchir le portail ?</h1>

    <div class="portail-credits">
        <p class="mb-0">&copy; Denieul Yann 2026, image générée avec Grok</p>
    </div>
</section>

<section class="accueil-saga">
    <div class="saga-infos">
        <h2>La saga commence ici</h2>
    </div>
    <div class="separateur">
        <span></span>
    </div>
    <div class="saga">
        <div class="saga-img">
            <img src="/images/LesEnfantsdesPortails.webp" alt="couverture du livre les enfants des portails" width="190" height="272">
        </div>
        <div class="saga-inner">
            <div class="statut">
                <p class="mb-0">À paraître</p>
            </div>
            <div class="title-saga">
                <h3>Le Pacte d'enfance</h3>
                <p class="saga-tome">Tome 1 · Dès 13 ans</p>
                <p class="saga-sortie">Sortie : janvier 2027</p>
            </div>
            <div class="decouvrir">
                <a class="decouvrir-link" href="#">Découvrir</a>
            </div>
        </div>
    </div>
</section>

<section class="accueil-univers">
    <div class="univers-title">
        <h2>Où en es-tu dans l'aventure ?</h2>
    </div>

    <p>Explore l'univers sans risque de spoilers.</p>

    <div class="accueil-boussole">
        <picture>
            <source srcset="/images/boussoleDesktop.svg" media="(min-width: 576px)"> 
            <img src="/images/Boussole.svg" alt="image d'une boussole">
        </picture>    
    </div>
    
    <div class="list-niveau">
        <label for="niveau" class="progression">Ma progression</label>
            <select name="niveau" id="niveau">
                <option value="decouverte">Je découvre la saga</option>
                <option value="tomeUn">J'ai lu le tome 1</option>
                <option value="tomeDeux">J'ai lu le tome 2</option>
                <option value="serie1">J'ai lu la première série</option>
            </select>
                <i class="fa-solid fa-caret-down"></i>
    </div>
    
    <div class="univers-text">
        <p class="mb-0">Tu ne verras que ce qui ne gâche rien : les héros et les lieux du tout début.</p>
    </div>
</section>

<section class="accueil-actualite">
    <div class="divider"></div>
    <div class="actu-title">
        <h2>Les dernières nouvelles du portail</h2>
    </div>
    <div class="actu">
        <div class="enveloppe">
            <picture>
                <source srcset="/images/lettreSceau.svg" media="(min-width: 576px)"> 
                <img class="img-fluid" src="/images/ImageActu.webp" alt="Image d'un journal">
            </picture>
        </div>
        <div class="statut">
        <p class="mb-0">Lancement</p>
        </div>
        <h3 class="mt-0">Le Pacte d'enfance arrive !</h3>
        <p class="mb-0">Janvier 2027 · sur Amazon</p>
    </div>
    <div class="decouvrir-actu">
        <a class="decouvrir-actu-link" href="#">Toutes les actus</a>
    </div>
</section>
    
<section class="accueil-news">
    <div class="news-title">
        <h2>Ne manque aucune aventure</h2>
    </div>
    <div class="separateur">
        <span></span>
    </div>
    <p class="mb-0 news-text">Les nouveautés de la saga directement dans ta boîte mail.</p>
<!--action retiré suite erreur  W3C à remettre quand la route et la page seront créées action="" -->
    <form method="POST" class="news-form">
        <div class="news-email">
            <label for="emailInput" class="form-label visually-hidden">Adresse email</label>
            <input type="email" class="form-control" id="emailInput" placeholder="Ton adresse e-mail" name="email" autocomplete="email" required>
        </div>
        <div class="sinscrire">
            <button class="btn sinscrire-link" type="submit">S'inscrire</button>
        </div>
    </form>
    <p class="mb-0 news-rgpd">Tu as moins de 15 ans ? Demande l'accord de tes parents. Désinscription en un clic. <a href="/?page=confidentialite"> Voir notre politique de confidentialité.</a></p>
</section>
    


</main>
<!--Contenu du footer-->
<?php
    require __DIR__ . '/partials/footer.php';
?>
</body>
</html>
