<?php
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

    // Constructeur de l'annonce et chargement des attributs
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
     * Getters de l'annonce
     */

    public function getIdentifiant(): string{
        return $this->identifiant;
    }

    /**
     * Getters de l'annonce
     */
    public function getTitre(): string{
        return $this->titre;
    }

    /**
     * Getters de la description de l'annonce
     */
    public function getDescription(): string{
        return $this->description;
    }   

    /**
     * Getters du salaire de l'annonce
     */
    public function getSalaire(): int{
        return $this->salaire;
    }

    /**
     * Getters du type de contrat de l'annonce
     */
    public function getTypeDeContrat(): string{
        return $this->typeDeContrat;
    }

    /**
     * Getters de la disponibilité de l'annonce
     */
    public function getEstDisponible(): bool{
        return $this->estDisponible;
    }   

    /**
     * Getters de l'email de l'entreprise
     */
    public function getEmailEntreprise(): string{
        return $this->emailEntreprise;
    }   

    /**
     * Getters de l'identifiant de l'adresse
     */
    public function getIdAdresse(): string{
        return $this->idAdresse;
    }   
    
    /**********************************************************************************************************
                                             Setters
    ************************************************************************************************************/

    /**
     * Setters de l'identifiant de l'annonce
     */
    public function setIdentifiant(string $pIdentifiant): void{
        $this->identifiant = $pIdentifiant;
    }

    /**
     * Setters du titre de l'annonce
     */
    public function setTitre(string $pTitre): void{
        $this->titre = $pTitre;
    }

    /**
     * Setters de la description de l'annonce
     */
    public function setDescription(string $pDescription): void{
        $this->description = $pDescription;
    }

    /**
     * Setters du salaire de l'annonce
     */
    public function setSalaire(int $pSalaire): void{
        $this->salaire = $pSalaire;
    }

    /**
     * Setters du type de contrat de l'annonce
     */
    public function setTypeDeContrat(string $pTypeDeContrat): void{
        $this->typeDeContrat = $pTypeDeContrat;
    }

    /**
     * Setters de la disponibilité de l'annonce
     */
    public function setEstDisponible(bool $pEstDisponible): void{
        $this->estDisponible = $pEstDisponible;
    }

    /**
     * Setters de l'email de l'entreprise
     */
    public function setEmailEntreprise(string $pEmailEntreprise): void{
        $this->emailEntreprise = $pEmailEntreprise;
    }

    /**
     * Setters de l'identifiant de l'adresse
     */
    public function setIdAdresse(string $pIdAdresse): void{
        $this->idAdresse = $pIdAdresse;
    }

}

?>