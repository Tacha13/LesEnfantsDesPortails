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

    //SELECT qui renvoie les infos d'un personnage selon son id ou null
    public function findById(int $id) : ?array 
    {
        $pdo = $this->database->getConnection();
        $stmt = $pdo->prepare("SELECT id_perso, nom_perso, prenom_perso, role_perso, age_perso, groupe_perso, lien_perso, citation_perso, presentation_perso FROM personnage WHERE id_perso = :id;");

        $stmt->execute(
            [
            ':id' => $id
            ]
        );

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
        
    }

    //UPDATE qui permet de mettre à jour les informations du personnage suite à modification par l'admin
    public function updatePerso(int $idPerso, string $prenomPerso, string $nomPerso, string $rolePerso, ?string $lienPerso, ?int $agePerso, ?string $citationPerso, string $presentationPerso, ?string $groupePerso): void
    {
        $pdo = $this->database->getConnection();
        $stmt = $pdo->prepare("UPDATE personnage SET prenom_perso = :prenomPerso, nom_perso = :nomPerso, role_perso = :rolePerso, lien_perso = :lienPerso, age_perso = :agePerso, citation_perso = :citationPerso, presentation_perso = :presentationPerso, groupe_perso = :groupePerso WHERE id_perso = :idPerso");

            $stmt->execute(
            [
            ':prenomPerso' => $prenomPerso,
            ':nomPerso' => $nomPerso,
            ':rolePerso' => $rolePerso,
            ':lienPerso' => $lienPerso,
            ':agePerso' => $agePerso,
            ':citationPerso' => $citationPerso,
            ':presentationPerso' => $presentationPerso,
            ':groupePerso' => $groupePerso,


            ':idPerso' => $idPerso
        ]
        ); 
    }

    //INSERT dans la table personnage des infos renseignées dans le formulaire
    public function createPerso(string $nomPerso, string $prenomPerso, string $rolePerso, ?int $agePerso, ?string $groupePerso, ?string $lienPerso, ?string $citationPerso, string $presentationPerso): void
    {
        $pdo = $this->database->getConnection();
        $stmt = $pdo->prepare("INSERT INTO personnage (nom_perso, prenom_perso, role_perso, age_perso, groupe_perso, lien_perso, citation_perso, presentation_perso) VALUES (:nomPerso, :prenomPerso, :rolePerso, :agePerso, :groupePerso, :lienPerso, :citationPerso, :presentationPerso);
        ");

        $stmt->execute(
            [
            ':nomPerso' => $nomPerso,
            ':prenomPerso' => $prenomPerso,
            ':rolePerso' => $rolePerso,
            ':agePerso' => $agePerso,
            ':groupePerso' => $groupePerso,
            ':lienPerso' => $lienPerso,
            ':citationPerso' => $citationPerso,
            ':presentationPerso' => $presentationPerso,
        ]
        );
    }

}