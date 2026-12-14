<?php

/**
 * Classe Annonce
 *
 * Cette classe représente une annonce publiée sur l'application Alternos.
 * Elle permet de gérer les informations principales d'une offre, telles que
 * son titre, sa description, son salaire, son type de contrat, sa disponibilité,
 * l'entreprise qui la publie et l'adresse associée.
 */
class Annonce{

    // Attributs
    private string $identifiant; // identifiant de l'annonce
    private string $titre;   // titre de l'annonce
    private string $description; // description de l'annonce
    private int $salaire; // salaire de l'annonce
    private string $typeDeContrat; // type de contrat de l'annonce
    private bool $estDisponible; // disponibilité de l'annonce
    private string $emailEntreprise; // email de l'entreprise
    private string $idAdresse; // identifiant de l'adresse

    /**
     * Constructeur
     *
     * Le constructeur initialise tous les attributs de l'annonce au moment
     * de sa création. Il reçoit toutes les informations nécessaires à partir
     * desquelles l'objet annonce est construit.
     *
     * @param string $pIdentifiant Identifiant de l'annonce
     * @param string $pTitre Titre de l'annonce
     * @param string $pDescription Description de l'annonce
     * @param int $pSalaire Salaire proposé par l'annonce
     * @param string $pTypeDeContrat Type de contrat de l'annonce
     * @param bool $pEstDisponible Disponibilité de l'annonce
     * @param string $pEmailEntreprise Adresse email de l'entreprise
     * @param string $pIdAdresse Identifiant de l'adresse
     */
    public function __construct(string $pIdentifiant, string $pTitre, string $pDescription, int $pSalaire, string $pTypeDeContrat, bool $pEstDisponible, string $pEmailEntreprise, string $pIdAdresse){
        $this->identifiant = $pIdentifiant;
        $this->titre = $pTitre;
        $this->description = $pDescription;
        $this->salaire = $pSalaire;
        $this->typeDeContrat = $pTypeDeContrat;
        $this->estDisponible = $pEstDisponible;
        $this->emailEntreprise = $pEmailEntreprise;
        $this->idAdresse = $pIdAdresse;
    }

    /**********************************************************************************************************
                                             Getters
    ***********************************************************************************************************/

    /**
     * Getter pour l'identifiant
     *
     * @return string Identifiant de l'annonce.
     */
    public function getIdentifiant(): string{
        return $this->identifiant;
    }

    /**
     * Getter pour le titre
     *
     * @return string Titre de l'annonce.
     */
    public function getTitre(): string{
        return $this->titre;
    }

    /**
     * Getter pour la description
     *
     * @return string Description de l'annonce.
     */
    public function getDescription(): string{
        return $this->description;
    }

    /**
     * Getter pour le salaire
     *
     * @return int Salaire proposé par l'annonce.
     */
    public function getSalaire(): int{
        return $this->salaire;
    }

    /**
     * Getter pour le type de contrat
     *
     * @return string Type de contrat de l'annonce.
     */
    public function getTypeDeContrat(): string{
        return $this->typeDeContrat;
    }

    /**
     * Getter pour la disponibilité
     *
     * @return bool Indique si l'annonce est disponible.
     */
    public function getEstDisponible(): bool{
        return $this->estDisponible;
    }

    /**
     * Getter pour l'email de l'entreprise
     *
     * @return string Adresse email de l'entreprise.
     */
    public function getEmailEntreprise(): string{
        return $this->emailEntreprise;
    }

    /**
     * Getter pour l'identifiant de l'adresse
     *
     * @return string Identifiant de l'adresse de l'annonce.
     */
    public function getIdAdresse(): string{
        return $this->idAdresse;
    }   
    
    /**********************************************************************************************************
                                             Setters
    ************************************************************************************************************/

    /**
     * Setter pour l'identifiant
     *
     * @param string $pIdentifiant Identifiant de l'annonce.
     */
    public function setIdentifiant(string $pIdentifiant): void{
        $this->identifiant = $pIdentifiant;
    }

    /**
     * Setter pour le titre
     *
     * @param string $pTitre Titre de l'annonce.
     */
    public function setTitre(string $pTitre): void{
        $this->titre = $pTitre;
    }

    /**
     * Setter pour la description
     *
     * @param string $pDescription Description de l'annonce.
     */
    public function setDescription(string $pDescription): void{
        $this->description = $pDescription;
    }

    /**
     * Setter pour le salaire
     *
     * @param int $pSalaire Salaire proposé par l'annonce.
     */
    public function setSalaire(int $pSalaire): void{
        $this->salaire = $pSalaire;
    }

    /**
     * Setter pour le type de contrat
     *
     * @param string $pTypeDeContrat Type de contrat de l'annonce.
     */
    public function setTypeDeContrat(string $pTypeDeContrat): void{
        $this->typeDeContrat = $pTypeDeContrat;
    }

    /**
     * Setter pour la disponibilité
     *
     * @param bool $pEstDisponible Indique si l'annonce est disponible.
     */
    public function setEstDisponible(bool $pEstDisponible): void{
        $this->estDisponible = $pEstDisponible;
    }

    /**
     * Setter pour l'email de l'entreprise
     *
     * @param string $pEmailEntreprise Adresse email de l'entreprise.
     */
    public function setEmailEntreprise(string $pEmailEntreprise): void{
        $this->emailEntreprise = $pEmailEntreprise;
    }

    /**
     * Setter pour l'identifiant de l'adresse
     *
     * @param string $pIdAdresse Identifiant de l'adresse de l'annonce.
     */
    public function setIdAdresse(string $pIdAdresse): void{
        $this->idAdresse = $pIdAdresse;
    }

}

?>