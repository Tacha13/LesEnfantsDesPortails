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
}
