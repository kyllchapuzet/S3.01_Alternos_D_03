<?php

/**
 * Classe CompteUtilisateurDAO
 *
 * Cette classe permet d'accéder aux comptes utilisateurs enregistrés dans la base de données.
 * Elle récupère, ajoute et transforme les données de la table CompteUtilisateur en objets.
 */
class CompteUtilisateurDAO
{
    /** @var PDO|null Connexion à la base de données. */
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
     * Retourne la connexion PDO utilisée par le DAO.
     *
     * @return PDO|null Connexion à la base de données.
     */
    public function getPdo(): ?PDO
    {
        return $this->pdo;
    }

    /**
     * Définit la connexion PDO utilisée par le DAO.
     *
     * @param PDO|null $pdo Connexion à la base de données.
     */
    public function setPdo(?PDO $pdo): void
    {
        $this->pdo = $pdo;
    }

    /**
     * Recherche un compte utilisateur à partir de son identifiant.
     *
     * @param int $id Identifiant du compte utilisateur.
     * @return CompteUtilisateur|null Le compte trouvé ou null s'il n'existe pas ou si la connexion est indisponible.
     */
    public function findById(int $id): ?CompteUtilisateur
    {
        if ($this->pdo === null) {
            return null;
        }

        $sql = "SELECT id, email, password, typeCompte
                FROM CompteUtilisateur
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
     * Recherche un compte utilisateur à partir de son adresse email.
     *
     * @param string $email Adresse email du compte utilisateur.
     * @return CompteUtilisateur|null Le compte trouvé ou null s'il n'existe pas ou si la connexion est indisponible.
     */
    public function findByEmail(string $email): ?CompteUtilisateur
    {
        if ($this->pdo === null) {
            return null;
        }

        $sql = "SELECT id, email, password, typeCompte
                FROM CompteUtilisateur
                WHERE email = :email";

        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':email' => $email]);
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $row = $pdoStatement->fetch();

        if ($row === false) {
            return null;
        }

        return $this->hydrate($row);
    }

    /**
     * Recherche tous les comptes utilisateurs.
     *
     * @return array Tableau contenant les comptes utilisateurs.
     */
    public function findAll(): array
    {
        if ($this->pdo === null) {
            return [];
        }

        $sql = "SELECT id, email, password, typeCompte
                FROM CompteUtilisateur";

        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);

        return $this->hydrateAll($pdoStatement->fetchAll());
    }
    
    /**
     * Ajoute un compte utilisateur dans la base de données.
     *
     * @param CompteUtilisateur $compteUtilisateur Compte utilisateur à enregistrer.
     */
    public function insert(CompteUtilisateur $compteUtilisateur): void
    {
        if ($this->pdo === null) {
            return;
        }

        $sql = "INSERT INTO CompteUtilisateur
                    (id, email, password, typeCompte)
                VALUES
                    (:id, :email, :password, :typeCompte)";

        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':id' => $compteUtilisateur->getId(),
            ':email' => $compteUtilisateur->getEmail(),
            ':password' => $compteUtilisateur->getPassword(),
            ':typeCompte' => $compteUtilisateur->getTypeCompte()?->value
        ]);
    }

    /**
     * Transforme une ligne de résultat en objet CompteUtilisateur.
     *
     * @param array $tableauAssoc Ligne issue de la base de données.
     * @return CompteUtilisateur Objet CompteUtilisateur hydraté.
     */
    public function hydrate(array $tableauAssoc): CompteUtilisateur
    {
        $typeCompte = isset($tableauAssoc['typeCompte'])
            ? TypeCompte::from($tableauAssoc['typeCompte'])
            : null;

        return new CompteUtilisateur(
            isset($tableauAssoc['id']) ? (int) $tableauAssoc['id'] : null,
            $tableauAssoc['email'] ?? null,
            $tableauAssoc['password'] ?? null,
            $typeCompte
        );
    }

    /**
     * Transforme plusieurs lignes de résultat en objets CompteUtilisateur.
     *
     * @param array $tableau Lignes issues de la base de données.
     * @return array Tableau d'objets CompteUtilisateur.
     */
    public function hydrateAll(array $tableau): array
    {
        $listeComptes = [];

        foreach ($tableau as $tableauAssoc) {
            $listeComptes[] = $this->hydrate($tableauAssoc);
        }

        return $listeComptes;
    }

    /**
     * Vérifie la correspondance entre une adresse email et un mot de passe.
     *
     * @param string $email Adresse email du compte utilisateur.
     * @param string $password Mot de passe à vérifier.
     * @return bool true si les informations correspondent, false sinon.
     */
    public function verifieCorrespondance(string $email, string $password): bool
    {
        if ($this->pdo === null) {
            return false;
        }

        $sql = "SELECT password FROM CompteUtilisateur WHERE email = :email";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':email' => $email]);
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $row = $pdoStatement->fetch();

        if ($row === false) {
            return false;
        }

        return password_verify($password, $row['password']);
    }
}
?>
