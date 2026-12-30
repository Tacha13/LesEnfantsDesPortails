<?php

namespace Tacha\LesEnfantsDesPortails\Controller;


class AdminController {

    //Fonction qui affiche le tableau de bord administrateur
    public function showDashBoard(): void {
    $this->checkAdmin();
    require __DIR__ . '/../../templates/admin/admin.php';
    }
    
    //Fonction qui redirige vers la page login si le role est non admin ou non connecté 
    public function checkAdmin(): void {
        if (!isset($_SESSION ['user_id'])) {
            header('location:/?page=connexion');
            exit;
        }
    }


}