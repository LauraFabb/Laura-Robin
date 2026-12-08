<?php

namespace Utilisateurs;

use Database;
use PDO;
use PDOException;

class UtilisateursManager
{
    private PDO $pdo;

    public function __construct()
    {
        // ⚠ À ALIGNER : mets ici EXACTEMENT la même façon d'obtenir la connexion
        // que dans QuestionsManager::__construct() (ligne 11 de ce fichier).
        $this->pdo = Database::getConnection();
    }

    public function trouverParEmail(string $email): ?Utilisateur
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, email, mot_de_passe, role FROM utilisateurs WHERE email = :email'
        );
        $stmt->execute([':email' => $this->normaliser($email)]);

        return $this->hydrater($stmt->fetch(PDO::FETCH_ASSOC));
    }

    public function trouverParId(int $id): ?Utilisateur
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, email, mot_de_passe, role FROM utilisateurs WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);

        return $this->hydrater($stmt->fetch(PDO::FETCH_ASSOC));
    }

    public function emailExiste(string $email): bool
    {
        return $this->trouverParEmail($email) !== null;
    }

    /**
     * Crée un compte et retourne son id, ou null si l'email est déjà pris.
     * Le mot de passe est hashé ici : il n'est jamais stocké en clair.
     */
    public function creer(string $email, string $motDePasse): ?int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO utilisateurs (email, mot_de_passe) VALUES (:email, :hash)'
        );

        try {
            $stmt->execute([
                ':email' => $this->normaliser($email),
                ':hash'  => password_hash($motDePasse, PASSWORD_DEFAULT),
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') { // violation de UNIQUE : email déjà utilisé
                return null;
            }
            throw $e;
        }

        return (int) $this->pdo->lastInsertId();
    }

    /** "  Robin@Fynj.CH " et "robin@fynj.ch" doivent être le même compte. */
    private function normaliser(string $email): string
    {
        return strtolower(trim($email));
    }

    private function hydrater(array|false $ligne): ?Utilisateur
    {
        if ($ligne === false) {
            return null;
        }

        return new Utilisateur(
            (int) $ligne['id'],
            $ligne['email'],
            $ligne['mot_de_passe'],
            $ligne['role']
        );
    }
}
