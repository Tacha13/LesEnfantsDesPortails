<?php

namespace Tacha\LesEnfantsDesPortails\Controller;

use Tacha\LesEnfantsDesPortails\Repository\PersonnageRepository;



class AdminController {

    private PersonnageRepository $personnageRepository;

    public function __construct(PersonnageRepository $personnageRepository)
    {
        $this->personnageRepository = $personnageRepository;
    }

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

    //Fonction qui vérifie l'utilisateur est connecté sinon retour à la page de connexion
    public function showListPersonnages(): void 
    {
        $this->checkAdmin();
        $listPersonnages = $this->personnageRepository->findAllPerso();

        require __DIR__ . '/../../templates/admin/liste_personnages.php';
    }

}