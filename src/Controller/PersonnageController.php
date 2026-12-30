<?php

namespace Tacha\LesEnfantsDesPortails\Controller;

use Tacha\LesEnfantsDesPortails\Repository\PersonnageRepository;


class PersonnageController {

    private PersonnageRepository $personnageRepository;

    public function __construct(PersonnageRepository $personnageRepository)
    {
        $this->personnageRepository = $personnageRepository;
    }

      //Fonction qui récupère la liste des personnages auprès du repo puis les affiche dans le template personnages 
    public function showPersos(): void
    {
        $persos = $this->personnageRepository->findAllPerso();

        require __DIR__ . '/../../templates/personnages.php';
    }

    //Fonction qui récupère les infos d'un personnage avec findById et renvoie à la page fiche_personnage    
    public function showDetailPerso(): void 
    {
        if (isset($_GET['id_perso'])) {
            $perso = $this->personnageRepository->findById((int)$_GET['id_perso']);
                if ($perso === null) {
                    $erreurId = new ErreurController();
                    $erreurId->pageIntrouvable();
                }else {
            require __DIR__ . '/../../templates/fiche_personnage.php';
                }

        } else {
            header('location:/?page=personnages');
            exit;
        }
        
    }

    //Fonction qui renvoie à la liste des personnages
    public function showListPersonnages(): void 
    {
        $listPersonnages = $this->personnageRepository->findAllPerso();

        require __DIR__ . '/../../templates/admin/liste_personnages.php';
    }

        //Fonction qui récupère les infos d'un personnage avec findById et renvoie à la page de modification du personnage  
    public function showUpdatePerso(): void 
    {
        if (isset($_GET['id_perso'])) {
            $perso = $this->personnageRepository->findById((int)$_GET['id_perso']);
                if ($perso === null) {
                    $erreurId = new ErreurController();
                    $erreurId->pageIntrouvable();
                }else {
            require __DIR__ . '/../../templates/admin/personnage_update.php';
                }

        } else {
            header('location:/?page=admin');
            exit;
        }
        
    }

    public function updatePerso(): void 
    {
        $prenom_perso = ($_POST['prenom_perso'] ?? '');
        $idPerso = (int)$_GET['id_perso'];

        $this->personnageRepository->updatePerso($idPerso, $prenom_perso);

        header('location:/?page=liste_personnages');
            exit;
    }

}
