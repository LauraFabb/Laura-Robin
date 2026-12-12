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

    
    public function creer(string $prenom, string $nom, string $email, string $motDePasse, string $langue = 'fr'): ?int
    {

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
        // ── Mot de passe oublié ─────────────────────────────────

    /** Crée un token valable 1 heure et renvoie sa version en clair (pour le lien du mail). */
    public function creerReinitialisation(int $idUtilisateur): string {
        $token = bin2hex(random_bytes(32));

        $stmt = $this->pdo->prepare(
            'INSERT INTO reinitialisations_mdp (id_utilisateur, token_hash, date_expiration)
             VALUES (:id, :hash, DATE_ADD(NOW(), INTERVAL 1 HOUR))'
        );
        $stmt->execute([
            ':id'   => $idUtilisateur,
            ':hash' => hash('sha256', $token), // on ne stocke jamais le token en clair
        ]);

        return $token;
    }

    /** Renvoie l'id de l'utilisateur si le token est valide (pas expiré, pas déjà utilisé). */
    public function trouverIdParToken(string $token): ?int {
        $stmt = $this->pdo->prepare(
            'SELECT id_utilisateur FROM reinitialisations_mdp
             WHERE token_hash = :hash AND date_utilisation IS NULL AND date_expiration > NOW()'
        );
        $stmt->execute([':hash' => hash('sha256', $token)]);
        $id = $stmt->fetchColumn();

        return $id === false ? null : (int) $id;
    }

    /** Change le mot de passe et marque le token comme utilisé. */
    public function changerMotDePasse(string $token, string $motDePasse): bool {
        $id = $this->trouverIdParToken($token);

        if ($id === null) {
            return false;
        }

        $stmt = $this->pdo->prepare('UPDATE utilisateurs SET mot_de_passe_hash = :hash WHERE id = :id');
        $stmt->execute([
            ':hash' => password_hash($motDePasse, PASSWORD_DEFAULT),
            ':id'   => $id,
        ]);

        $stmt = $this->pdo->prepare('UPDATE reinitialisations_mdp SET date_utilisation = NOW() WHERE token_hash = :hash');
        $stmt->execute([':hash' => hash('sha256', $token)]);

        return true;
    }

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
