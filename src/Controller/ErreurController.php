<?php

namespace Tacha\LesEnfantsDesPortails\Controller;


class ErreurController {

    //Fonction qui renvoie à la page d'erreur 404, page introuvable
    public function pageIntrouvable(): void 
    {
        http_response_code(404);
        require __DIR__ . '/../../templates/404.php';
    }
}