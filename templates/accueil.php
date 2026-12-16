<!--Contenu du head-->
<?php
    $title = "Accueil Les Enfants des Portails";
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
        <img class="img-fluid" src="/images/Hero portail accueil .webp" alt="Image de la bibilothèque avec un halo de lumière" width="390" height="292">
    </div>   
    <h1 class="accueil-title">Oseras-tu franchir le portail ?</h1>
    <div class="portail-credits">
        <p class="mb-0">&copy; Denieul Yann 2026, image générée avec Grok</p>
    </div>
</section>
<section class="accueil-saga">
    <div class="saga-title">
        <h2>La saga commence ici</h2>
    </div>
    <div class="separateur">
        <span></span>
    </div>
    <div class="saga-img">
        <img src="/images/LPE - Les Enfants des Portails.webp" alt="couverture du livre les enfants des portails" width="190" height="272">
    </div>
    <div class="badge">
        <p class="mb-0">A paraître</p>
    </div>
    <div class="title-saga">
        <h3>Le pacte d'enfance</h3>
        <p class="saga-tome">Tome 1 · Dès 13 ans</p>
        <p class="saga-sortie">Sortie : janvier 2027</p>
    </div>
    <div class="decouvrir">
        <a href="#">Découvrir</a>
    </div>
</section>

<section class="accueil-univers">
    <div class="univers-title">
        <h2>Où en es-tu dans l'aventure ?</h2>
    </div>
    <p>Explore l'univers sans risque de spoilers.</p>
    <div class="accueil-boussole">
        <img src="/images/Boussole.svg" alt="image d'une boussole">
    </div>
    <div class="univers-statut">
        <p class="mb-0">Ma progression</p>
    </div>
    <div class="list-niveau">
        <label for="niveau"></label>
            <select name="niveau" id="niveau">
                <option value="debutant">Je découvre la saga</option>
                <option value="tomeUn">J'ai lu le tome 1</option>
                <option value="tomeDeux">J'ai lu le tome 2</option>
                <option value="serie1">J'ai lu la première série</option>
            </select>
    </div>
    <div class="univers-text">
        <p class="mb-0">Tu ne verras que ce qui ne gâche rien : les héros et les lieux du tout début.</p>
    </div>
</section>
    


</main>
<!--Contenu du footer-->
<?php
    require __DIR__ . '/partials/footer.php';
?>
</body>
</html>
