<?php

/**
 * Classe EntrepriseDAO
 *
 * Cette classe permet d'accéder aux entreprises enregistrées dans la base de données.
 * Elle récupère, ajoute et transforme les données de la table Entreprise en objets.
 */
class EntrepriseDAO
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
     * Recherche une entreprise à partir de son identifiant
     *
     * @param int $id Identifiant de l'entreprise.
     * @return Entreprise|null L'entreprise trouvée ou null si elle n'existe pas.
     */
    public function findById(int $id): ?Entreprise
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

    /**
     * Recherche toutes les entreprises
     *
     * @return array Tableau contenant les entreprises.
     */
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

    /**
     * Recherche toutes les entreprises associées à un compte utilisateur
     *
     * @param string $idCompte Identifiant du compte utilisateur.
     * @return array Tableau contenant les entreprises associées au compte.
     */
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

    /**
     * Ajoute une entreprise dans la base de données
     *
     * @param Entreprise $entreprise Entreprise à enregistrer.
     * @return void
     */
    public function insert(Entreprise $entreprise): void
    {
        if ($this->pdo === null) {
            return;
        }

        $sql = "INSERT INTO Entreprise
                    (nom, domaine, nbEmployes, description, logo, idCompte)
                VALUES
                    (:nom, :domaine, :nbEmployes, :description, :logo, :idCompte)";

        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':nom' => $entreprise->getNom(),
            ':domaine' => $entreprise->getDomaine(),
            ':nbEmployes' => $entreprise->getNbEmployes(),
            ':description' => $entreprise->getDescription(),
            ':logo' => $entreprise->getLogo(),
            ':idCompte' => $entreprise->getIdCompte()
        ]);
    }

    /**
     * Met à jour les informations d'une entreprise à partir de l'identifiant de son compte.
     */
    public function update(int $idCompte, ?string $nom, ?string $domaine, ?int $nbEmployes): void
    {
        if ($this->pdo === null) {
            return;
        }

        $sql = "UPDATE Entreprise
                SET nom = :nom, domaine = :domaine, nbEmployes = :nbEmployes
                WHERE idCompte = :idCompte";

        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':nom' => $nom,
            ':domaine' => $domaine,
            ':nbEmployes' => $nbEmployes,
            ':idCompte' => $idCompte
        ]);
    }

    /**
     * Transforme une ligne de résultat en objet Entreprise
     *
     * @param array $tableauAssoc Ligne issue de la base de données.
     * @return Entreprise Objet Entreprise hydraté.
     */
    public function hydrate(array $tableauAssoc): Entreprise
    {
        $objetEntreprise = new Entreprise();

        $objetEntreprise->setId(isset($tableauAssoc['id']) ? (int) $tableauAssoc['id'] : null);
        $objetEntreprise->setNom($tableauAssoc['nom'] ?? null);
        $objetEntreprise->setDomaine($tableauAssoc['domaine'] ?? null);

        $nbEmployes = $tableauAssoc['nbEmployes'] ?? null;
        $objetEntreprise->setNbEmployes($nbEmployes !== null ? (int) $nbEmployes : null);

        $objetEntreprise->setDescription($tableauAssoc['description'] ?? null);
        $objetEntreprise->setLogo($tableauAssoc['logo'] ?? null);
        $objetEntreprise->setIdCompte($tableauAssoc['idCompte'] ?? null);

        return $objetEntreprise;
    }

    /**
     * Transforme plusieurs lignes de résultat en objets Entreprise
     *
     * @param array $tableau Lignes issues de la base de données.
     * @return array Tableau d'objets Entreprise.
     */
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
