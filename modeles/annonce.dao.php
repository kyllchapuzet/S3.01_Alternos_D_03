<?php

/**
 * Classe AnnonceDAO
 *
 * Cette classe permet d'accéder aux annonces enregistrées dans la base de données.
 * Elle récupère, ajoute et transforme les données de la table Annonce en objets.
 */
class AnnonceDAO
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
     * Recherche une annonce à partir de son identifiant
     *
     * @param string $identifiant Identifiant de l'annonce.
     * @return Annonce|null L'annonce trouvée ou null si elle n'existe pas.
     */
    public function findById(string $identifiant): ?Annonce
    {
        $sql = "SELECT id AS identifiant, titre, posteRecherche, description, salaire, typeDeContrat,
                       estDisponible, emailEntreprise, idAdresse
                FROM Annonce
                WHERE id = :identifiant";

        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':identifiant' => $identifiant]);
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $row = $pdoStatement->fetch();

        if ($row === false) {
            return null;
        }

        return $this->hydrate($row);
    }

    /**
     * Recherche toutes les annonces
     *
     * @return array Tableau contenant les annonces.
     */
    public function findAll(): array
    {
        $sql = "SELECT id AS identifiant, titre, posteRecherche, description, salaire, typeDeContrat,
                       estDisponible, emailEntreprise, idAdresse
                FROM Annonce";

        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);

        return $this->hydrateAll($pdoStatement->fetchAll());
    }

    /**
     * Recherche toutes les annonces publiées par une entreprise
     *
     * @param string $emailEntreprise Adresse email de l'entreprise.
     * @return array Tableau contenant les annonces de l'entreprise.
     */
    public function findAllByEntreprise(string $emailEntreprise): array
    {
        $sql = "SELECT id AS identifiant, titre, posteRecherche, description, salaire, typeDeContrat,
                       estDisponible, emailEntreprise, idAdresse
                FROM Annonce
                WHERE emailEntreprise = :emailEntreprise";

        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':emailEntreprise' => $emailEntreprise]);
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);

        return $this->hydrateAll($pdoStatement->fetchAll());
    }

    /**
     * Ajoute une annonce dans la base de données
     *
     * @param Annonce $annonce Annonce à enregistrer.
     */
    public function insert(Annonce $annonce): void
    {
        $sql = "INSERT INTO Annonce
                    (identifiant, titre, description, salaire, typeDeContrat,
                     estDisponible, emailEntreprise, idAdresse)
                VALUES
                    (:identifiant, :titre, :description, :salaire, :typeDeContrat,
                     :estDisponible, :emailEntreprise, :idAdresse)";

        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':identifiant' => $annonce->getIdentifiant(),
            ':titre' => $annonce->getTitre(),
            ':description' => $annonce->getDescription(),
            ':salaire' => $annonce->getSalaire(),
            ':typeDeContrat' => $annonce->getTypeDeContrat(),
            ':estDisponible' => (int) $annonce->getEstDisponible(),
            ':emailEntreprise' => $annonce->getEmailEntreprise(),
            ':idAdresse' => $annonce->getIdAdresse()
        ]);
    }

    /**
     * Transforme une ligne de résultat en objet Annonce
     *
     * @param array $tableauAssoc Ligne issue de la base de données.
     * @return Annonce Objet Annonce hydraté.
     */
    public function hydrate(array $tableauAssoc): Annonce
    {
        return new Annonce(
            $tableauAssoc['identifiant'],
            $tableauAssoc['titre'],
            $tableauAssoc['description'],
            $tableauAssoc['salaire'],
            $tableauAssoc['typeDeContrat'],
            $tableauAssoc['estDisponible'],
            $tableauAssoc['emailEntreprise'],
            $tableauAssoc['idAdresse']
        );
    }

    /**
     * Transforme plusieurs lignes de résultat en objets Annonce
     *
     * @param array $tableau Lignes issues de la base de données.
     * @return array Tableau d'objets Annonce.
     */
    public function hydrateAll(array $tableau): array
    {
        $listeAnnonces = [];

        foreach ($tableau as $tableauAssoc) {
            $listeAnnonces[] = $this->hydrate($tableauAssoc);
        }

        return $listeAnnonces;
    }
}
