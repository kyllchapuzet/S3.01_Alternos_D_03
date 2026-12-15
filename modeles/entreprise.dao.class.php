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

    public function findByEmail(string $email): ?Entreprise
    {
        $sql = "SELECT email, nom, domaine, `nbEmployés` AS nbEmployes, description, logo
                FROM Entreprise
                WHERE email = :email";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':email' => $email]);
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $tableauAssoc = $pdoStatement->fetch();
        if ($tableauAssoc == false) {
            return null;
        }
        return $this->hydrate($tableauAssoc);
    }

    public function hydrate(array $tableauAssoc): ?Entreprise
    {
        $entreprise = new Entreprise();
        $entreprise->setEmail($tableauAssoc['email']);
        $entreprise->setNom($tableauAssoc['nom']);
        $entreprise->setDomaine($tableauAssoc['domaine']);
        $entreprise->setNbEmployes($tableauAssoc['nbEmployes'] === null ? null : (int) $tableauAssoc['nbEmployes']);
        $entreprise->setDescription($tableauAssoc['description']);
        $entreprise->setLogo($tableauAssoc['logo']);
        return $entreprise;
    }
}