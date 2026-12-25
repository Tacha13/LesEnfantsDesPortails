<?php

namespace Tacha\LesEnfantsDesPortails\Controller;

class PersonnagesController {

//Fonction qui renvoie à la page de la liste des personnages
    public function listPersonnages(): void 
    {
        require __DIR__ . '/../../templates/personnages.php';
    }
}