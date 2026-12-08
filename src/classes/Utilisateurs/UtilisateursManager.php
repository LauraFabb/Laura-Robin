<?php

namespace Utilisateurs;

use Database;
use PDO;
use PDOException;

class UtilisateursManager
{
    private const COLONNES = 'id, prenom, nom, email, mot_de_passe_hash, role, langue';

    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = (new Database())->getPdo();
    }

    public function trouverParEmail(string $email): ?Utilisateur
    {
        $stmt = $this->pdo->prepare(
            'SELECT ' . self::COLONNES . ' FROM utilisateurs WHERE email = :email'
        );
        $stmt->execute([':email' => $this->normaliser($email)]);

        return $this->hydrater($stmt->fetch(PDO::FETCH_ASSOC));
    }

    public function trouverParId(int $id): ?Utilisateur
    {
        $stmt = $this->pdo->prepare(
            'SELECT ' . self::COLONNES . ' FROM utilisateurs WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);

        return $this->hydrater($stmt->fetch(PDO::FETCH_ASSOC));
    }

    public function emailExiste(string $email): bool
    {
        return $this->trouverParEmail($email) !== null;
    }

    /**
     * Crée un compte et retourne son id, ou null si le compte n'a pas été créé
     * (email déjà utilisé, par exemple).
     * Le mot de passe est hashé ici : il n'est jamais stocké en clair.
     */
    public function creer(string $prenom, string $nom, string $email, string $motDePasse, string $langue = 'fr'): ?int
    {
        // La colonne `langue` est un ENUM('fr','en') : on ne lui envoie rien d'autre
        if (!in_array($langue, ['fr', 'en'], true)) {
            $langue = 'fr';
        }

        $stmt = $this->pdo->prepare(
            'INSERT INTO utilisateurs (prenom, nom, email, mot_de_passe_hash, langue)
             VALUES (:prenom, :nom, :email, :hash, :langue)'
        );

        try {
            $stmt->execute([
                ':prenom' => trim($prenom),
                ':nom'    => trim($nom),
                ':email'  => $this->normaliser($email),
                ':hash'   => password_hash($motDePasse, PASSWORD_DEFAULT),
                ':langue' => $langue,
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') { // violation de UNIQUE : email déjà utilisé
                return null;
            }
            throw $e;
        }

        // Si PDO n'est pas en mode "exceptions", un échec ne lève rien mais ne crée aucune ligne :
        // lastInsertId() vaut alors 0. On ne renvoie un id que s'il est réel.
        $id = (int) $this->pdo->lastInsertId();

        return $id > 0 ? $id : null;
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
            $ligne['prenom'],
            $ligne['nom'],
            $ligne['email'],
            $ligne['mot_de_passe_hash'],
            $ligne['role'],
            $ligne['langue']
        );
    }
}
