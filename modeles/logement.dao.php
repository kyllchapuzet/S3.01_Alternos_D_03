<?php

class LogementDao
{
    private ?PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo;
    }


    public function find(int $id): Logement{
        $sql = "SELECT * FROM Logement WHERE id = :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array(':id' => $id));
        $pdoStatement->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'Logement');
        $row = $pdoStatement->fetch();
        $logement = new Logement($row['id'], $row['adresse'], $row['lienPhotos'], $row['numTelProprio'], $row['emailProprio'], $row['loyer']);
        return $logement;
    }


    public function findAll(): array{
        
        $sql = "SELECT * FROM Logement";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $pdoStatement->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'Logement');
        $tableau = $pdoStatement->fetchAll();
        return $tableau;
    }

    public function insert(Logement $logement): void
    {
        $sql = "INSERT INTO Logement (adresse, lienPhotos, numTelProprio, emailProprio, loyer) 
                VALUES (:adresse, :lienPhotos, :numTelProprio, :emailProprio, :loyer)";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':adresse' => $logement->getAdresse(),
            ':lienPhotos' => $logement->getLienPhotos(),
            ':numTelProprio' => $logement->getNumTelProprio(),
            ':emailProprio' => $logement->getEmailProprio(),
            ':loyer' => $logement->getLoyer()
        ]);
    }

    public function update(Logement $logement): void{
        
        $sql = "UPDATE Logement 
                SET adresse = :adresse, lienPhotos = :lienPhotos, numTelProprio = :numTelProprio, emailProprio = :emailProprio, loyer = :loyer 
                WHERE id = :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':id' => $logement->getId(),
            ':adresse' => $logement->getAdresse(),
            ':lienPhotos' => $logement->getLienPhotos(),
            ':numTelProprio' => $logement->getNumTelProprio(),
            ':emailProprio' => $logement->getEmailProprio(),
            ':loyer' => $logement->getLoyer()
        ]);
    }


    public function delete(int $id): void{
        $sql = "DELETE FROM Logement WHERE id = :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':id' => $id]);
    }

        public function hydrate(array $tableauAssoc): ?Logement
    {
        $logement = new Logement();
        $logement->setId($tableauAssoc['id']);
        $logement->setAdresse($tableauAssoc['adresse']);
        $logement->setLienPhotos($tableauAssoc['lienPhotos']);
        $logement->setNumTelProprio($tableauAssoc['numTelProprio']);
        $logement->setEmailProprio($tableauAssoc['emailProprio']);
        $logement->setLoyer($tableauAssoc['loyer']);
        return $logement;
    }

    public function getPdo(): ?PDO
    {
        return $this->pdo;
    }

    public function setPdo(?PDO $pdo): void
    {
        $this->pdo = $pdo;
    }
}
