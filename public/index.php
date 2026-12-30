<?php 

require_once __DIR__ . '/../vendor/autoload.php';

use Tacha\LesEnfantsDesPortails\Database;
use Tacha\LesEnfantsDesPortails\Controller\AccueilController;
use Tacha\LesEnfantsDesPortails\Controller\ErreurController;
use Tacha\LesEnfantsDesPortails\Controller\PersonnageController;
use Tacha\LesEnfantsDesPortails\Repository\PersonnageRepository;
use Tacha\LesEnfantsDesPortails\Controller\ConnexionController;


$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..', ['.env.docker']);
$dotenv->load();

$database = new Database();
$accueilController = new AccueilController();
$personnageRepository = new PersonnageRepository($database);
$personnageController = new PersonnageController($personnageRepository);
$erreurController = new ErreurController();
$connexionController = new ConnexionController();


$page = $_GET['page'] ?? 'accueil'; //prends page dans l'adresse, et si elle n'existe pas, prends 'accueil'

match ($page) {
    'accueil' => $accueilController->showAccueil(),
    'personnages' => $personnageController->showPersos(),
    'fiche_personnage' => $personnageController->showDetailPerso(),
    'connexion' => $connexionController->showLogin(),

    default => $erreurController->pageIntrouvable()
};

