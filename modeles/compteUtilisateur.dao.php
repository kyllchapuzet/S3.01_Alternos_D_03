<?php

class CompteUtilisateurDAO
{
    private ?PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
    }

    public function getPdo(): ?PDO
    {
    }

    public function setPdo(?PDO $pdo): void
    {
    }

    public function findById(int $id): ?CompteUtilisateur
    {
    }

    public function findAll(): array
    {
    }

    public function findAllByTypeCompte(TypeCompte $typeCompte): array
    {
    }

    public function insert(CompteUtilisateur $compteUtilisateur): void
    {
    }

    public function hydrate(array $tableauAssoc): CompteUtilisateur
    {
    }

    public function hydrateAll(array $tableau): array
    {
    }
}
?>
