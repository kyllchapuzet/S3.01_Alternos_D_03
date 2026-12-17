<?php

/**
 * Classe Etudiant
 *
 * Cette classe représente un étudiant inscrit sur l'application Alternos.
 * Elle permet de gérer les informations principales de l'étudiant, telles que
 * son identifiant de compte, son nom, son prénom, son adresse, son numéro
 * de téléphone et le lien vers son CV.
 */
class Etudiant
{
    // Attributs
    
    private ?string $id; // identifiant de l'etudiant
    private ?string $nom; // nom de l'étudiant
    private ?string $prenom; // prénom de l'étudiant
    private ?string $adresse; // adresse de l'étudiant
    private ?string $numTel; // numéro de téléphone de l'étudiant
    private ?string $lienCV; // lien vers le CV de l'étudiant
    private ?string $idCompte; // identifiant du compte utilisateur associé à l'étudiant

    /**
     * Constructeur
     *
     * Le constructeur initialise tous les attributs de l'étudiant au moment
     * de sa création.
     *
     * @param string|null $pId Identifiant de l'étudiant
     * @param string|null $pNom Nom de l'étudiant
     * @param string|null $pPrenom Prénom de l'étudiant
     * @param string|null $pAdresse Adresse de l'étudiant
     * @param string|null $pNumTel Numéro de téléphone de l'étudiant
     * @param string|null $pLienCV Lien vers le CV de l'étudiant
     * @param string|null $pIdCompte Identifiant du compte utilisateur associé à l'étudiant
     */
    public function __construct(?string $pId = null, ?string $pNom = null, ?string $pPrenom = null, ?string $pAdresse = null, ?string $pNumTel = null, ?string $pLienCV = null, ?string $pIdCompte = null)
    {
        $this->id = $pId;
        $this->idCompte = $pIdCompte;
        $this->nom = $pNom;
        $this->prenom = $pPrenom;
        $this->adresse = $pAdresse;
        $this->numTel = $pNumTel;
        $this->lienCV = $pLienCV;
        $this->idCompte = $pIdCompte;
    }

    /**********************************************************************************************************
                                             Getters
    ***********************************************************************************************************/
                                        

    /**
     * Getter pour l'identifiant de l'étudiant
     *
     * @return string|null Identifiant de l'étudiant.
     */
    public function getId(): ?string
    {
        return $this->id;
    }

    /**
     * Getter pour le nom
     *
     * @return string|null Nom de l'étudiant.
     */
    public function getNom(): ?string
    {
        return $this->nom;
    }

    /**
     * Getter pour le prénom
     *
     * @return string|null Prénom de l'étudiant.
     */
    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    /**
     * Getter pour l'adresse
     *
     * @return string|null Adresse de l'étudiant.
     */
    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    /**
     * Getter pour le numéro de téléphone
     *
     * @return string|null Numéro de téléphone de l'étudiant.
     */
    public function getNumTel(): ?string
    {
        return $this->numTel;
    }

    /**
     * Getter pour le lien du CV
     *
     * @return string|null Lien vers le CV de l'étudiant.
     */
    public function getLienCV(): ?string
    {
        return $this->lienCV;
    }

    /**
     * Getter pour l'identifiant du compte utilisateur associé à l'étudiant
     *
     * @return string|null identifiant du compte utilisateur associé à l'étudiant
     */
    public function getIdCompte(): ?string
    {
        return $this->idCompte;
    }

    /**********************************************************************************************************
                                             Setters
    ***********************************************************************************************************/

    /**
     * Setter pour l'identifiant de l'étudiant
     *
     * @param string|null $pId Identifiant de l'étudiant.
     */
    public function setId(?string $pId): void
    {
        $this->id = $pId;
    }

    /**
     * Setter pour le nom
     *
     * @param string|null $pNom Nom de l'étudiant.
     */
    public function setNom(?string $pNom): void
    {
        $this->nom = $pNom;
    }

    /**
     * Setter pour le prénom
     *
     * @param string|null $pPrenom Prénom de l'étudiant.
     */
    public function setPrenom(?string $pPrenom): void
    {
        $this->prenom = $pPrenom;
    }

    /**
     * Setter pour l'adresse
     *
     * @param string|null $pAdresse Adresse de l'étudiant.
     */
    public function setAdresse(?string $pAdresse): void
    {
        $this->adresse = $pAdresse;
    }

    /**
     * Setter pour le numéro de téléphone
     *
     * @param string|null $pNumTel Numéro de téléphone de l'étudiant.
     */
    public function setNumTel(?string $pNumTel): void
    {
        $this->numTel = $pNumTel;
    }

    /**
     * Setter pour le lien du CV
     *
     * @param string|null $pLienCV Lien vers le CV de l'étudiant.
     */
    public function setLienCV(?string $pLienCV): void
    {
        $this->lienCV = $pLienCV;
    }

    /**
     * Setter pour l'identifiant du compte utilisateur associé à l'étudiant
     *
     * @param string|null $pIdCompte Identifiant du compte utilisateur associé à l'étudiant.
     */
    public function setIdCompte(?string $pIdCompte): void
    {
        $this->idCompte = $pIdCompte;
    }
}

?>
