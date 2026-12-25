<?php

/**
 * Classe EtudiantDAO
 *
 * Cette classe permet d'accéder aux étudiants enregistrés dans la base de données.
 * Elle récupère, ajoute et transforme les données de la table Etudiant en objets.
 */
class EtudiantDAO
{
    private ?PDO $pdo;

    /**
     * Constructeur
     *
     * @param PDO|null $pdo Connexion à la base de données.
     */
    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo;
    }

    /**
     * Getter pour la connexion PDO
     *
     * @return PDO|null Connexion à la base de données.
     */
    public function getPdo(): ?PDO
    {
        return $this->pdo;
    }

    /**
     * Setter pour la connexion PDO
     *
     * @param PDO|null $pdo Connexion à la base de données.
     */
    public function setPdo(?PDO $pdo): void
    {
        $this->pdo = $pdo;
    }

    /**
     * Recherche un étudiant à partir de son identifiant
     *
     * @param int $id Identifiant de l'étudiant.
     * @return Etudiant|null L'étudiant trouvé ou null si il n'existe pas.
     */
    public function findById(int $id): ?Etudiant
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

    /**
     * Recherche tous les étudiants
     *
     * @return array Tableau contenant les étudiants.
     */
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

    /**
     * Recherche tous les étudiants associés à un compte utilisateur
     *
     * @param string $idCompte Identifiant du compte utilisateur.
     * @return array Tableau contenant les étudiants associés au compte.
     */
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

    /**
     * Ajoute un étudiant dans la base de données
     *
     * @param Etudiant $etudiant Étudiant à enregistrer.
     * @return void
     */
    public function insert(Etudiant $etudiant): void
    {
        if ($this->pdo === null) {
            return;
        }

        $sql = "INSERT INTO Etudiant
                    (nom, prenom, adresse, numTel, lienCV, idCompte)
                VALUES
                    (:nom, :prenom, :adresse, :numTel, :lienCV, :idCompte)";

        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':nom' => $etudiant->getNom(),
            ':prenom' => $etudiant->getPrenom(),
            ':adresse' => $etudiant->getAdresse(),
            ':numTel' => $etudiant->getNumTel(),
            ':lienCV' => $etudiant->getLienCV(),
            ':idCompte' => $etudiant->getIdCompte()
        ]);
    }

    /**
     * Met à jour les informations d'un étudiant à partir de l'identifiant de son compte.
     */
    public function update(int $idCompte, ?string $nom, ?string $prenom, ?string $adresse, ?string $numTel): void
    {
        if ($this->pdo === null) {
            return;
        }

        $sql = "UPDATE Etudiant
                SET nom = :nom, prenom = :prenom, adresse = :adresse, numTel = :numTel
                WHERE idCompte = :idCompte";

        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':adresse' => $adresse,
            ':numTel' => $numTel,
            ':idCompte' => $idCompte
        ]);
    }

    /**
     * Transforme une ligne de résultat en objet Etudiant
     *
     * @param array $tableauAssoc Ligne issue de la base de données.
     * @return Etudiant Objet Etudiant hydraté.
     */
    public function hydrate(array $tableauAssoc): Etudiant
    {
        return new Etudiant(
            isset($tableauAssoc['id']) ? (int) $tableauAssoc['id'] : null,
            $tableauAssoc['nom'] ?? null,
            $tableauAssoc['prenom'] ?? null,
            $tableauAssoc['adresse'] ?? null,
            $tableauAssoc['numTel'] ?? null,
            $tableauAssoc['lienCV'] ?? null,
            $tableauAssoc['idCompte'] ?? null
        );
    }

    /**
     * Transforme plusieurs lignes de résultat en objets Etudiant
     *
     * @param array $tableau Lignes issues de la base de données.
     * @return array Tableau d'objets Etudiant.
     */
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
