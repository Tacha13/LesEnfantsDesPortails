<?php 

require_once __DIR__ . '/../vendor/autoload.php';

use Tacha\LesEnfantsDesPortails\Database;
use Tacha\LesEnfantsDesPortails\Controller\AccueilController;
use Tacha\LesEnfantsDesPortails\Controller\ErreurController;
use Tacha\LesEnfantsDesPortails\Controller\PersonnagesController;


$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..', ['.env.docker']);
$dotenv->load();

$database = new Database();
$accueilController = new AccueilController();
$personnagesController = new PersonnagesController();
$erreurController = new ErreurController();


$page = $_GET['page'] ?? 'accueil'; //prends page dans l'adresse, et si elle n'existe pas, prends 'accueil'

match ($page) {
    'accueil' => $accueilController->showAccueil(),
    'personnages' => $personnagesController->listPersonnages(),
    default => $erreurController->pageIntrouvable()
};

