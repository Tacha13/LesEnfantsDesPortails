<?php

namespace Tacha\LesEnfantsDesPortails\Repository;

use Tacha\LesEnfantsDesPortails\Database;
use PDO;

class CompteRepository
{
    private Database $database;

    public function __construct(Database $database)
    {
        $this->database = $database;
    }

//SELECT qui renvoie les infos d'un utilisateur selon la correspondance d'email
    public function findByEmail(string $email): ?array
    {
        $pdo = $this->database->getConnection();
        $stmt = $pdo->prepare("SELECT id_compte, prenom_user, email_user, mot_de_passe_hash, `role`, actif FROM compte WHERE email_user = :email;
        ");

        $stmt->execute([
            ':email' => $email
        ]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    
//Fonction qui vide les infos de $_SESSION et la détruit pour déconnexion et renvoie sur la page de connexion
    public function logout(): void {
        $_SESSION = [];
        session_destroy();
        header('location:/?page=connexion');
        exit;
    }
}