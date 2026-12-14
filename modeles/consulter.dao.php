<?php

class ConsulterDAO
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

    public function findByEmailEtudiant(string $emailEtudiant): array
    {
        $sql = "SELECT emailEtudiant, identifiantLogement
                FROM consulter
                WHERE emailEtudiant = :emailEtudiant";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':emailEtudiant' => $emailEtudiant]);
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);

        return $this->hydrate($pdoStatement->fetch());
    }

    public function find(string $emailEtudiant, string $identifiantLogement): ?Consulter
    {
        $sql = "SELECT emailEtudiant, identifiantLogement
                FROM consulter
                WHERE emailEtudiant = :emailEtudiant
                AND identifiantLogement = :identifiantLogement";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':emailEtudiant' => $emailEtudiant,
            ':identifiantLogement' => $identifiantLogement
        ]);
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $tableauAssoc = $pdoStatement->fetch();

        return $tableauAssoc === false ? null : $this->hydrate($tableauAssoc);
    }

    public function insert(Consulter $consulter): void
    {
        $sql = "INSERT INTO consulter (emailEtudiant, identifiantLogement)
                VALUES (:emailEtudiant, :identifiantLogement)";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':emailEtudiant' => $consulter->getemailEtudiant(),
            ':identifiantLogement' => $consulter->getidentifiantLogement()
        ]);
    }

    public function delete(string $emailEtudiant, string $identifiantLogement): void
    {
        $sql = "DELETE FROM consulter
                WHERE emailEtudiant = :emailEtudiant
                AND identifiantLogement = :identifiantLogement";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':emailEtudiant' => $emailEtudiant,
            ':identifiantLogement' => $identifiantLogement
        ]);
    }

    public function update(Consulter $consulter, string $ancienEmailEtudiant, string $ancienIdentifiantLogement): void
    {
        $sql = "UPDATE consulter
                SET emailEtudiant = :nouvelEmailEtudiant,
                    identifiantLogement = :nouvelIdentifiantLogement
                WHERE emailEtudiant = :ancienEmailEtudiant
                AND identifiantLogement = :ancienIdentifiantLogement";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':nouvelEmailEtudiant' => $consulter->getemailEtudiant(),
            ':nouvelIdentifiantLogement' => $consulter->getidentifiantLogement(),
            ':ancienEmailEtudiant' => $ancienEmailEtudiant,
            ':ancienIdentifiantLogement' => $ancienIdentifiantLogement
        ]);
    }

    public function hydrate(array $tableauAssoc): Consulter
    {
        $consulter = new Consulter();
        $consulter->setemailEtudiant($tableauAssoc['emailEtudiant']);
        $consulter->setidentifiantLogement($tableauAssoc['identifiantLogement']);
        return $consulter;
    }

    public function hydrateAll(array $tableau): array
    {
        $listeConsultations = [];
        foreach ($tableau as $tableauAssoc) {
            $listeConsultations[] = $this->hydrate($tableauAssoc);
        }
        return $listeConsultations;
    }
}
