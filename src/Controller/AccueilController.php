<?php

namespace Tacha\LesEnfantsDesPortails\Controller;

class AccueilController 
{
    //Fonction qui renvoie à la page d'accueil
    public function showAccueil(): void 
    {
        require __DIR__ . '/../../templates/accueil.php';
    }
}
