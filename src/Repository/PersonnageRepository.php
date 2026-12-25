<?php

namespace Tacha\LesEnfantsDesPortails\Repository;

use Tacha\LesEnfantsDesPortails\Database;
use PDO;

class PersonnageRepository {

private Database $database;

    public function __construct(Database $database)
    {
        $this->database = $database;
    }

     //SELECT des personnages dans la table personnage, et renvoie toute la liste
    public function findAllPerso(): array {
        $pdo = $this->database->getConnection();
        $stmt = $pdo->prepare("SELECT id_perso, nom_perso, prenom_perso, role_perso, age_perso, citation_perso, presentation_perso FROM personnage ORDER BY prenom_perso;");

        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

}