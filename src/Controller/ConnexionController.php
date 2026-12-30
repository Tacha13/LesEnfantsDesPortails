<?php

namespace Tacha\LesEnfantsDesPortails\Controller;

class ConnexionController 
{
    //Fonction qui renvoie à la page d'accueil
    public function showLogin(): void 
    {
        require __DIR__ . '/../../templates/auth/connexion.php';
    }
}