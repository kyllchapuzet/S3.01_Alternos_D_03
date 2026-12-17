<?php

/**
 * Classe Entreprise
 *
 * Cette classe représente une entreprise inscrite sur l'application Alternos.
 * Elle permet de gérer les informations principales de l'entreprise, telles que
 * son identifiant, son nom, son domaine d'activité, son nombre d'employés,
 * sa description, son logo et l'identifiant de son compte utilisateur.
 */
class Entreprise
{
    // Attributs
    private ?string $id; // identifiant de l'entreprise
    private ?string $nom; // nom de l'entreprise
    private ?string $domaine; // domaine d'activité de l'entreprise
    private ?int $nbEmployes; // nombre d'employés de l'entreprise
    private ?string $description; // description de l'entreprise
    private ?string $logo; // lien vers le logo de l'entreprise
    private ?string $idCompte; // identifiant du compte utilisateur associé à l'entreprise

    /**
     * Constructeur
     *
     * Le constructeur initialise tous les attributs de l'entreprise au moment
     * de sa création.
     *
     * @param string|null $pId Identifiant de l'entreprise
     * @param string|null $pNom Nom de l'entreprise
     * @param string|null $pDomaine Domaine d'activité de l'entreprise
     * @param int|null $pNbEmployes Nombre d'employés de l'entreprise
     * @param string|null $pDescription Description de l'entreprise
     * @param string|null $pLogo Lien vers le logo de l'entreprise
     * @param string|null $pIdCompte Identifiant du compte utilisateur associé à l'entreprise
     */
    public function __construct(
        ?string $pId = null,
        ?string $pNom = null,
        ?string $pDomaine = null,
        ?int $pNbEmployes = null,
        ?string $pDescription = null,
        ?string $pLogo = null,
        ?string $pIdCompte = null
    ) {
        $this->id = $pId;
        $this->nom = $pNom;
        $this->domaine = $pDomaine;
        $this->nbEmployes = $pNbEmployes;
        $this->description = $pDescription;
        $this->logo = $pLogo;
        $this->idCompte = $pIdCompte;
    }

    /**********************************************************************************************************
                                             Getters
    ***********************************************************************************************************/

    /**
     * Getter pour l'identifiant de l'entreprise
     *
     * @return string|null Identifiant de l'entreprise.
     */
    public function getId(): ?string
    {
        return $this->id;
    }

    /**
     * Getter pour le nom
     *
     * @return string|null Nom de l'entreprise.
     */
    public function getNom(): ?string
    {
        return $this->nom;
    }

    /**
     * Getter pour le domaine d'activité
     *
     * @return string|null Domaine d'activité de l'entreprise.
     */
    public function getDomaine(): ?string
    {
        return $this->domaine;
    }

    /**
     * Getter pour le nombre d'employés
     *
     * @return int|null Nombre d'employés de l'entreprise.
     */
    public function getNbEmployes(): ?int
    {
        return $this->nbEmployes;
    }

    /**
     * Getter pour la description
     *
     * @return string|null Description de l'entreprise.
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * Getter pour le logo
     *
     * @return string|null Lien vers le logo de l'entreprise.
     */
    public function getLogo(): ?string
    {
        return $this->logo;
    }

    /**
     * Getter pour l'identifiant du compte utilisateur associé
     *
     * @return string|null Identifiant du compte utilisateur associé à l'entreprise.
     */
    public function getIdCompte(): ?string
    {
        return $this->idCompte;
    }

    /**********************************************************************************************************
                                             Setters
    ***********************************************************************************************************/

    /**
     * Setter pour l'identifiant de l'entreprise
     *
     * @param string|null $id Identifiant de l'entreprise.
     */
    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    /**
     * Setter pour le nom
     *
     * @param string|null $nom Nom de l'entreprise.
     */
    public function setNom(?string $nom): void
    {
        $this->nom = $nom;
    }

    /**
     * Setter pour le domaine d'activité
     *
     * @param string|null $domaine Domaine d'activité de l'entreprise.
     */
    public function setDomaine(?string $domaine): void
    {
        $this->domaine = $domaine;
    }

    /**
     * Setter pour le nombre d'employés
     *
     * @param int|null $nbEmployes Nombre d'employés de l'entreprise.
     */
    public function setNbEmployes(?int $nbEmployes): void
    {
        $this->nbEmployes = $nbEmployes;
    }

    /**
     * Setter pour la description
     *
     * @param string|null $description Description de l'entreprise.
     */
    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    /**
     * Setter pour le logo
     *
     * @param string|null $logo Lien vers le logo de l'entreprise.
     */
    public function setLogo(?string $logo): void
    {
        $this->logo = $logo;
    }

    /**
     * Setter pour l'identifiant du compte utilisateur associé
     *
     * @param string|null $idCompte Identifiant du compte utilisateur associé à l'entreprise.
     */
    public function setIdCompte(?string $idCompte): void
    {
        $this->idCompte = $idCompte;
    }
}