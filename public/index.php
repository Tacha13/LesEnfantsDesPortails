<?php 

require_once __DIR__ . '/../vendor/autoload.php';

use Tacha\LesEnfantsDesPortails\Controller\AccueilController;

$accueilController = new AccueilController();

if (!isset($_GET['page']) || $_GET['page'] === 'accueil') {
    $accueilController->showAccueil();
}
