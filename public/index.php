<?php 

require_once __DIR__ . '/../vendor/autoload.php';

use Tacha\LesEnfantsDesPortails\Database;
use Tacha\LesEnfantsDesPortails\Controller\AccueilController;
use Tacha\LesEnfantsDesPortails\Controller\ErreurController;

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..', ['.env.docker']);
$dotenv->load();

$database = new Database();
$accueilController = new AccueilController();
$erreurController = new ErreurController();


if (!isset($_GET['page']) || $_GET['page'] === 'accueil') {
    $accueilController->showAccueil();
}else {
    $erreurController->pageIntrouvable();
}
