<?php

class EtudiantDAO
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

    public function findById(string $id): ?Etudiant
    {
        if ($this->pdo === null) {
            return null;
        }

        $sql = "SELECT id, nom, prenom, adresse, numTel, lienCV, idCompte
                FROM Etudiant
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

        $sql = "SELECT id, nom, prenom, adresse, numTel, lienCV, idCompte
                FROM Etudiant";

        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);

        return $this->hydrateAll($pdoStatement->fetchAll());
    }

    public function findAllByCompteUtilisateur(string $idCompte): array
    {
        if ($this->pdo === null) {
            return [];
        }

        $sql = "SELECT id, nom, prenom, adresse, numTel, lienCV, idCompte
                FROM Etudiant
                WHERE idCompte = :idCompte";

        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':idCompte' => $idCompte]);
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);

        return $this->hydrateAll($pdoStatement->fetchAll());
    }

    public function insert(Etudiant $etudiant): void
    {
        if ($this->pdo === null) {
            return;
        }

        $sql = "INSERT INTO Etudiant
                    (id, nom, prenom, adresse, numTel, lienCV, idCompte)
                VALUES
                    (:id, :nom, :prenom, :adresse, :numTel, :lienCV, :idCompte)";

        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':id' => $etudiant->getId(),
            ':nom' => $etudiant->getNom(),
            ':prenom' => $etudiant->getPrenom(),
            ':adresse' => $etudiant->getAdresse(),
            ':numTel' => $etudiant->getNumTel(),
            ':lienCV' => $etudiant->getLienCV(),
            ':idCompte' => $etudiant->getIdCompte()
        ]);
    }

    public function hydrate(array $tableauAssoc): Etudiant
    {
        return new Etudiant(
            $tableauAssoc['id'] ?? null,
            $tableauAssoc['nom'] ?? null,
            $tableauAssoc['prenom'] ?? null,
            $tableauAssoc['adresse'] ?? null,
            $tableauAssoc['numTel'] ?? null,
            $tableauAssoc['lienCV'] ?? null,
            $tableauAssoc['idCompte'] ?? null
        );
    }

    public function hydrateAll(array $tableau): array
    {
        $listeEtudiants = [];

        foreach ($tableau as $tableauAssoc) {
            $listeEtudiants[] = $this->hydrate($tableauAssoc);
        }

        return $listeEtudiants;
    }
}
?>
