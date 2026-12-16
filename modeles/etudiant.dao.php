<?php

class EtudiantDAO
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

    public function findById(string $id): ?Etudiant
    {
    }

    public function findAll(): array
    {
    }

    public function findAllByCompteUtilisateur(string $idCompte): array
    {
    }

    public function insert(Etudiant $etudiant): void
    {
    }

    public function hydrate(array $tableauAssoc): Etudiant
    {
    }

    public function hydrateAll(array $tableau): array
    {
    }

}
?>
