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
        $nom_perso = ($_POST['nom_perso'] ?? '');
        $role_perso = ($_POST['role_perso'] ?? '');
        $lien_perso = (($_POST['lien_perso'] ?? '') === '') ? 
                     null : ($_POST['lien_perso'] ?? '');
        $age_perso = (($_POST['age_perso'] ?? '') === '') ? 
                     null : (int)($_POST['age_perso'] ?? '');
        $citation_perso = (($_POST['citation_perso'] ?? '') === '') ? 
                     null : ($_POST['citation_perso'] ?? '');
        $presentation_perso = ($_POST['presentation_perso'] ?? '');
        $groupe_perso = (($_POST['groupe_perso'] ?? '') === '') ? 
                     null : ($_POST['groupe_perso'] ?? '');

        $idPerso = (int)$_GET['id_perso'];

        $this->personnageRepository->updatePerso($idPerso, $prenom_perso, $nom_perso, $role_perso, $lien_perso, $age_perso, $citation_perso, $presentation_perso, $groupe_perso);

        header('location:/?page=liste_personnages');
            exit;
    }

    //Fonction qui renvoie à la page de création d'un personnage   
    public function showPersoCreate(): void 
    {
        require __DIR__ . '/../../templates/admin/personnage_create.php';
    }

    //Fonction qui récupère le personnage créé dans le formulaire pour traitement dans la fonction create des personnages et redirige vers la liste des personnages
    public function createPersonnage(): void
    {
        $nomPerso = ($_POST['nom_perso'] ?? '');
        $prenomPerso = ($_POST['prenom_perso'] ?? '');
        $rolePerso = ($_POST['role_perso'] ?? '');
        $agePerso = (($_POST['age_perso'] ?? '') === '') ? 
                     null : (int)($_POST['age_perso'] ?? '');
        $groupePerso = (($_POST['groupe_perso'] ?? '') === '') ? 
                     null : ($_POST['groupe_perso'] ?? '');
        $lienPerso = (($_POST['lien_perso'] ?? '') === '') ? 
                     null : ($_POST['lien_perso'] ?? '');
        $citationPerso = (($_POST['citation_perso'] ?? '') === '') ? 
                     null : ($_POST['citation_perso'] ?? '');
        $presentationPerso = ($_POST['presentation_perso'] ?? '');


        $this->personnageRepository->createPerso($nomPerso, $prenomPerso, $rolePerso, $agePerso, $groupePerso, $lienPerso, $citationPerso, $presentationPerso);
        header('location:/?page=liste_personnages');
        exit;
    }
}
