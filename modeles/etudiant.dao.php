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
        $sql = "SELECT email, prenom, nom, adresse, numTel, lienCV FROM Etudiant WHERE email = :email";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':email' => $email]);
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $tableauAssoc = $pdoStatement->fetch();
        if ($tableauAssoc == false) {
            return null;
        }
        return $this->hydrate($tableauAssoc);
    }

    public function hydrate(array $tableauAssoc): Etudiant
    {
        $etudiant = new Etudiant();
        $etudiant->setEmail($tableauAssoc['email']);
        $etudiant->setPrenom($tableauAssoc['prenom']);
        $etudiant->setNom($tableauAssoc['nom']);
        $etudiant->setAdresse($tableauAssoc['adresse']);
        $etudiant->setNumTel($tableauAssoc['numTel']);
        $etudiant->setLienCV($tableauAssoc['lienCV']);
        return $etudiant;
    }
}
