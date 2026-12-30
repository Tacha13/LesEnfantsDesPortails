<?php

namespace Tacha\LesEnfantsDesPortails\Controller;

use Tacha\LesEnfantsDesPortails\Repository\CompteRepository;

class ConnexionController 
{
    private CompteRepository $compteRepository;
    

        public function __construct(CompteRepository $compteRepository)
    {
        $this->compteRepository = $compteRepository;
    }

    //Fonction qui renvoie à la page de connexion
    public function showLogin(): void 
    {
        require __DIR__ . '/../../templates/auth/connexion.php';
    }

//Fonction qui récupère les informations de connexion saisies, contrôle sur le mail si null ou pas, si le mot de passe hashé correspond au mot de passe saisi avec verify et si le compte est actif ou non et redirection selon le rôle du compte
    public function login(): void
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $resultMail = $this->compteRepository->findByEmail($email);

        if ($resultMail !== null) {
        if (password_verify($password, $resultMail['mot_de_passe_hash'])) {
            if ($resultMail['actif'] !== 1) {
                $_SESSION['erreurActif'] = "Vous ne pouvez pas vous connecter, votre compte est inactif.";
                header('location:/?page=connexion');
                exit;
            }
            //nouveau numéro de session quand la personne se connecte
            session_regenerate_id(true);
            //Enregistrement des infos trouvées en base dans $_SESSION
            $_SESSION['user_id'] = $resultMail['id_compte'];
            $_SESSION['user_email'] = $resultMail['email_user'];
            $_SESSION['user_prenom'] = $resultMail['prenom_user'];
            $_SESSION['user_role'] = $resultMail['role'];
            if ($_SESSION['user_role'] === 'admin_tech' || $_SESSION['user_role'] === 'admin_contenu') {
                header('location:/?page=admin');
                exit;
            } header('location:/?page=connexion');
                exit;
        }else {
            $_SESSION['erreurCompte'] = "L'email ou le mot de passe est incorrect, veuillez réessayer ou nous contacter.";
            header('location:/?page=connexion');
            exit;
        }
    } else {
            $_SESSION['erreurCompte'] = "L'email ou le mot de passe est incorrect, veuillez réessayer ou nous contacter.";
            header('location:/?page=connexion');
            exit;
        }
    }

    
//Fonction qui vide les infos de $_SESSION et la détruit pour déconnexion et renvoie sur la page de connexion
    public function logout(): void {
        $_SESSION = [];
        session_destroy();
        header('location:/?page=connexion');
        exit;
    }
}