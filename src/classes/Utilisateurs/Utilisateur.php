<?php

namespace Utilisateurs;

class Utilisateur
{
    public function __construct(
        private int $id,
        private string $prenom,
        private string $nom,
        private string $email,
        private string $motDePasseHash,
        private string $role,
        private string $langue
    ) {}

    public function getId(): int         { return $this->id; }
    public function getPrenom(): string  { return $this->prenom; }
    public function getNom(): string     { return $this->nom; }
    public function getEmail(): string   { return $this->email; }
    public function getRole(): string    { return $this->role; }
    public function getLangue(): string  { return $this->langue; }

    public function estAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** Compare le mot de passe tapé au hash stocké (on ne "déchiffre" jamais un hash). */
    public function verifierMotDePasse(string $motDePasse): bool
    {
        return password_verify($motDePasse, $this->motDePasseHash);
    }
}
