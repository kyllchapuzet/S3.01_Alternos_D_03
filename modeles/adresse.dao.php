<?php
// Description : dao de la classe adresse, qui est un attribut de plusieurs autres objets
// Auteur de la dernière modification : Hild Maxime
// Date de la dernière modification : 09/12/2026

// Description : dao de la classe adresse, qui est un attribut de plusieurs autres objets
// Auteur de la dernière modification : Hild Maxime
// Date de la dernière modification : 09/12/2026

class AdresseDAO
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

    public function findById(int $id): ?Adresse
    {
        $sql = "SELECT id, longitude, latitude, numero, rue, ville, departement FROM Adresse WHERE id = :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':id' => $id]);
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $tableauAssoc = $pdoStatement->fetch();
        if ($tableauAssoc == false) {
            return null;
        }
        return $this->hydrate($tableauAssoc);
    }

    public function hydrate(array $tableauAssoc): ?Adresse
    {
        $adresse = new Adresse();
        $adresse->setId($tableauAssoc['id']);
        $adresse->setLongitude($tableauAssoc['longitude']);
        $adresse->setLatitude($tableauAssoc['latitude']);
        $adresse->setNumero($tableauAssoc['numero']);
        $adresse->setRue($tableauAssoc['rue']);
        $adresse->setVille($tableauAssoc['ville']);
        $adresse->setDepartement($tableauAssoc['departement']);
        return $adresse;
    }
}
?>