<?php 

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use Tacha\LesEnfantsDesPortails\Database;
use Tacha\LesEnfantsDesPortails\Controller\AccueilController;
use Tacha\LesEnfantsDesPortails\Controller\ErreurController;
use Tacha\LesEnfantsDesPortails\Controller\PersonnageController;
use Tacha\LesEnfantsDesPortails\Repository\PersonnageRepository;
use Tacha\LesEnfantsDesPortails\Repository\CompteRepository;
use Tacha\LesEnfantsDesPortails\Controller\ConnexionController;
use Tacha\LesEnfantsDesPortails\Controller\AdminController;


$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..', ['.env.docker']);
$dotenv->load();

$database = new Database();
$accueilController = new AccueilController();
$personnageRepository = new PersonnageRepository($database);
$personnageController = new PersonnageController($personnageRepository);
$erreurController = new ErreurController();
$compteRepository = new CompteRepository($database);
$connexionController = new ConnexionController($compteRepository);
$adminController = new AdminController();


$page = $_GET['page'] ?? 'accueil'; //prends page dans l'adresse, et si elle n'existe pas, prends 'accueil'

$pagesAdmin = ['admin', 'liste_personnages', 'perso_update', 'personnage_create'];

if (in_array($page,$pagesAdmin)) {
    $adminController->checkAdmin();
}

match ($page) {
    'accueil' => $accueilController->showAccueil(),
    'personnages' => $personnageController->showPersos(),
    'fiche_personnage' => $personnageController->showDetailPerso(),
    'connexion' => ($_SERVER['REQUEST_METHOD'] === 'POST') ?
                    $connexionController->login() : $connexionController->showLogin(),
    'admin' => $adminController->showDashBoard(),
    'deconnexion' => $connexionController->logout(),
    'liste_personnages' => $personnageController->showListPersonnages(),
    'perso_update' => ($_SERVER['REQUEST_METHOD'] === 'POST') ?
                    $personnageController->updatePerso() : $personnageController->showUpdatePerso(),
    'personnage_create' => ($_SERVER['REQUEST_METHOD'] === 'POST') ?
                            $personnageController->createPersonnage() : $personnageController->showPersoCreate(),

    default => $erreurController->pageIntrouvable()
};

