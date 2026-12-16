<?php

class CompteUtilisateurDAO
{
    private ?PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo;
    }

    public function getPdo(): ?PDO
    {
        return $this->pdo;
    }

    public function setPdo(?PDO $pdo): void
    {
        $this->pdo = $pdo;
    }

    public function findById(int $id): ?CompteUtilisateur
    {
        if ($this->pdo === null) {
            return null;
        }

        $sql = "SELECT id, email, password, typeCompte
                FROM CompteUtilisateur
                WHERE id = :id";

        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':id' => $id]);
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $row = $pdoStatement->fetch();

        if ($row === false) {
            return null;
        }

        return $this->hydrate($row);
    }

    public function findAll(): array
    {
        if ($this->pdo === null) {
            return [];
        }

        $sql = "SELECT id, email, password, typeCompte
                FROM CompteUtilisateur";

        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);

        return $this->hydrateAll($pdoStatement->fetchAll());
    }

    public function findAllByTypeCompte(TypeCompte $typeCompte): array
    {
        if ($this->pdo === null) {
            return [];
        }

        $sql = "SELECT id, email, password, typeCompte
                FROM CompteUtilisateur
                WHERE typeCompte = :typeCompte";

        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':typeCompte' => $typeCompte->value]);
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);

        return $this->hydrateAll($pdoStatement->fetchAll());
    }

    public function insert(CompteUtilisateur $compteUtilisateur): void
    {
        if ($this->pdo === null) {
            return;
        }

        $sql = "INSERT INTO CompteUtilisateur
                    (id, email, password, typeCompte)
                VALUES
                    (:id, :email, :password, :typeCompte)";

        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':id' => $compteUtilisateur->getId(),
            ':email' => $compteUtilisateur->getEmail(),
            ':password' => $compteUtilisateur->getPassword(),
            ':typeCompte' => $compteUtilisateur->getTypeCompte()?->value
        ]);
    }

    public function hydrate(array $tableauAssoc): CompteUtilisateur
    {
        $typeCompte = isset($tableauAssoc['typeCompte'])
            ? TypeCompte::from($tableauAssoc['typeCompte'])
            : null;

        return new CompteUtilisateur(
            isset($tableauAssoc['id']) ? (int) $tableauAssoc['id'] : null,
            $tableauAssoc['email'] ?? null,
            $tableauAssoc['password'] ?? null,
            $typeCompte
        );
    }

    public function hydrateAll(array $tableau): array
    {
        $listeComptes = [];

        foreach ($tableau as $tableauAssoc) {
            $listeComptes[] = $this->hydrate($tableauAssoc);
        }

        return $listeComptes;
    }
}
?>
