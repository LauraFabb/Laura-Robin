<?php
namespace Categories;

interface CategoriesManagerInterface {
    public function getAll(): array;
    public function getAllClassees(array $profil): array;
    public function ajouter(string $nom, string $description, int $salaireMin, int $salaireMax, int $risqueIa): void;
    public function supprimer(int $id): void;
}
