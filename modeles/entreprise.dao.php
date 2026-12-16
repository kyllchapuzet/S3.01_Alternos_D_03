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
        $sql = "SELECT email, nom FROM Entreprise WHERE email = :email";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':email' => $email]);
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $entreprise = $pdoStatement->fetch();
        if ($entreprise == false) {
            return null;
        }
        return $this->hydrate($entreprise);
    }


    public function emailExiste(string $email): bool
    {
        return $this->findByEmail($email) !== null;
    }

    public function Insert(string $email, string $motDePasseClair): bool
    {
        if ($this->pdo === null) {
            return false;
        }

        $salt = '$2y$07$usesomesillystringforsalt$';
        $motDePasseCrypte = crypt($motDePasseClair, $salt);

        $sql = "INSERT INTO Entreprise (email, password) VALUES (:email, :password)";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':email' => $email,
            ':password' => $motDePasseCrypte,
        ]);
    }



    public function hydrate(array $tableauAssoc): ?Entreprise
    {
        $objetEntreprise = new Entreprise();
        $objetEntreprise->setEmail($tableauAssoc['email']);
        $objetEntreprise->setNom($tableauAssoc['nom']);
        return $objetEntreprise;
    }

    public function verifieCorrespondance(string $email, string $motDePasse): bool
    {
        $sql = "SELECT password FROM Entreprise WHERE email = :email";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':email' => $email]);
        $entreprise = $pdoStatement->fetch(PDO::FETCH_ASSOC);

        if ($entreprise === false) {
            return false;
        }

        $salt = '$2y$07$usesomesillystringforsalt$';
        $motDePasseCrypte = crypt($motDePasse, $salt);

        return hash_equals($entreprise['password'], $motDePasseCrypte);
    }

    public function findInformationsEntreprise(string $email): ?array
    {
        $sql = "SELECT Entreprise.*, Adresse.latitude, Adresse.longitude
                FROM Entreprise
                INNER JOIN Annonce ON Entreprise.email = Annonce.emailEntreprise
                INNER JOIN Adresse ON Annonce.idAdresse = Adresse.id
                WHERE Entreprise.email = :email";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':email' => $email]);
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $tableauAssoc = $pdoStatement->fetch();
        if ($tableauAssoc == false) {
            return null;
        }
        return $tableauAssoc;
    }
}
