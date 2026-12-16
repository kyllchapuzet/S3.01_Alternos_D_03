<?php

class EntrepriseDAO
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

    public function findById(string $id): ?Entreprise
    {
        if ($this->pdo === null) {
            return null;
        }

        $sql = "SELECT id, nom, domaine, nbEmployes, description, logo, idCompte
                FROM Entreprise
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

        $sql = "SELECT id, nom, domaine, nbEmployes, description, logo, idCompte
                FROM Entreprise";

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

        $sql = "SELECT id, nom, domaine, nbEmployes, description, logo, idCompte
                FROM Entreprise
                WHERE idCompte = :idCompte";

        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':idCompte' => $idCompte]);
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);

        return $this->hydrateAll($pdoStatement->fetchAll());
    }

    public function insert(Entreprise $entreprise): void
    {
        if ($this->pdo === null) {
            return;
        }

        $sql = "INSERT INTO Entreprise
                    (id, nom, domaine, nbEmployes, description, logo, idCompte)
                VALUES
                    (:id, :nom, :domaine, :nbEmployes, :description, :logo, :idCompte)";

        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':id' => $entreprise->getId(),
            ':nom' => $entreprise->getNom(),
            ':domaine' => $entreprise->getDomaine(),
            ':nbEmployes' => $entreprise->getNbEmployes(),
            ':description' => $entreprise->getDescription(),
            ':logo' => $entreprise->getLogo(),
            ':idCompte' => $entreprise->getIdCompte()
        ]);
    }

    public function hydrate(array $tableauAssoc): Entreprise
    {
        $objetEntreprise = new Entreprise();

        $objetEntreprise->setId($tableauAssoc['id'] ?? null);
        $objetEntreprise->setNom($tableauAssoc['nom'] ?? null);
        $objetEntreprise->setDomaine($tableauAssoc['domaine'] ?? null);

        $nbEmployes = $tableauAssoc['nbEmployes'] ?? null;
        $objetEntreprise->setNbEmployes($nbEmployes !== null ? (int) $nbEmployes : null);

        $objetEntreprise->setDescription($tableauAssoc['description'] ?? null);
        $objetEntreprise->setLogo($tableauAssoc['logo'] ?? null);
        $objetEntreprise->setIdCompte($tableauAssoc['idCompte'] ?? null);

        return $objetEntreprise;
    }

    public function hydrateAll(array $tableau): array
    {
        $listeEntreprises = [];

        foreach ($tableau as $tableauAssoc) {
            $listeEntreprises[] = $this->hydrate($tableauAssoc);
        }

        return $listeEntreprises;
    }
}
?>
