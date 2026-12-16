<?php

class EntrepriseDAO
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

    public function findById(string $id): ?Entreprise
    {
    }

    public function findAll(): array
    {
    }

    public function findAllByCompteUtilisateur(string $idCompte): array
    {
    }

    public function insert(Entreprise $entreprise): void
    {
    }

    public function hydrate(array $tableauAssoc): Entreprise
    {
    }

    public function hydrateAll(array $tableau): array
    {
    }
}
?>
