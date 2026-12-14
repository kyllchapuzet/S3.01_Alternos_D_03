<?php

class PostulerDao{
    private ?PDO $pdo;


public function __construct(?PDO $pdo = null) {
        $this->pdo = $pdo;
    }

    /**
     * Get the value of pdo
     */ 
    public function getPdo(): ?PDO {
            return $this->pdo;
        }


    /**
     * Set the value of pdo
     *
     */        
    public function setPdo(?PDO $pdo): void {
        $this->pdo = $pdo;
    }

 public function find(string $emailEtudiant, int $identifiantAnnonce): ?Postuler{
        $sql = "SELECT * FROM Postuler WHERE emailEtudiant = :emailEtudiant AND identifiantAnnonce = :identifiantAnnonce";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array(
            ':emailEtudiant' => $emailEtudiant,
            ':identifiantAnnonce' => $identifiantAnnonce
        ));
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $tableauAssoc = $pdoStatement->fetch();
        if($tableauAssoc == false){
            return null;
        }
        $postuler = $this->hydrate($tableauAssoc);
        return $postuler;
    }

    public function findAll(): array{
        $sql = "SELECT * FROM Postuler";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $tableau = $pdoStatement->fetchAll();
        $postulers = $this->hydrateMany($tableau);
        return $postulers;
    }

    public function findByEtudiant(string $emailEtudiant): array{
        $sql = "SELECT * FROM Postuler WHERE emailEtudiant = :emailEtudiant";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array(':emailEtudiant' => $emailEtudiant));
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $tableau = $pdoStatement->fetchAll();
        $postulers = $this->hydrateMany($tableau);
        return $postulers;
    }


    public function findByAnnonce(int $identifiantAnnonce): array{
        $sql = "SELECT * FROM Postuler WHERE identifiantAnnonce = :identifiantAnnonce";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array(':identifiantAnnonce' => $identifiantAnnonce));
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $tableau = $pdoStatement->fetchAll();
        $postulers = $this->hydrateMany($tableau);
        return $postulers;
    }

    public function hydrate(array $tableauAssoc): Postuler {
            $postuler = new Postuler();
            $postuler->setEmailEtudiant($tableauAssoc['emailEtudiant']);
            $postuler->setIdentifiantAnnonce($tableauAssoc['identifiantAnnonce']);
            $postuler->setDate($tableauAssoc['date']);
            return $postuler;
        }

    public function hydrateMany(array $tableau): array {
            $postulers = [];
            foreach ($tableau as $tableauAssoc) {
                $postulers[] = $this->hydrate($tableauAssoc);
            }
            return $postulers;
        }

    
    public function insert(Postuler $postuler): void{
        $sql = "INSERT INTO Postuler (emailEtudiant, identifiantAnnonce, date) VALUES (:emailEtudiant, :identifiantAnnonce, :date)";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array(
            ':emailEtudiant' => $postuler->getEmailEtudiant(),
            ':identifiantAnnonce' => $postuler->getIdentifiantAnnonce(),
            ':date' => $postuler->getDate()
        ));
    }

    public function delete(string $emailEtudiant, int $identifiantAnnonce): void{
        $sql = "DELETE FROM Postuler WHERE emailEtudiant = :emailEtudiant AND identifiantAnnonce = :identifiantAnnonce";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array(
            ':emailEtudiant' => $emailEtudiant,
            ':identifiantAnnonce' => $identifiantAnnonce
        ));
    }

    public function update(Postuler $postuler): void{
        $sql = "UPDATE Postuler SET date = :date WHERE emailEtudiant = :emailEtudiant AND identifiantAnnonce = :identifiantAnnonce";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array(
            ':emailEtudiant' => $postuler->getEmailEtudiant(),
            ':identifiantAnnonce' => $postuler->getIdentifiantAnnonce(),
            ':date' => $postuler->getDate()
        ));
    }
}

?>