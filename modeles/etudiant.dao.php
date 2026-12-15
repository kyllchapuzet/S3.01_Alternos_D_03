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

    public function findByEmail(string $email): ?Etudiant
    {
        $sql = "SELECT email, prenom, nom FROM Etudiant WHERE email = :email";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':email' => $email]);
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $row = $pdoStatement->fetch();
        if ($row == false) {
            return null;
        }
        return $this->hydrate($row);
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

        $sql = "INSERT INTO Etudiant (email, password) VALUES (:email, :password)";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':email' => $email,
            ':password' => $motDePasseCrypte,
        ]);
    }






    public function hydrate(array $row): ?Etudiant
    {
        $objetEtudiant = new Etudiant();
        $objetEtudiant->setEmail($row['email']);
        $objetEtudiant->setPrenom($row['prenom']);
        $objetEtudiant->setNom($row['nom']);
        return $objetEtudiant;
    }

    public function verifieCorrespondance(string $email, string $motDePasse): bool
    {
        $sql = "SELECT password FROM Etudiant WHERE email = :email";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':email' => $email]);
        $row = $pdoStatement->fetch(PDO::FETCH_ASSOC);

        if ($row === false) {
            return false;
        }

        $salt = '$2y$07$usesomesillystringforsalt$';
        $motDePasseCrypte = crypt($motDePasse, $salt);

        return hash_equals($row['password'], $motDePasseCrypte);
    }
}
