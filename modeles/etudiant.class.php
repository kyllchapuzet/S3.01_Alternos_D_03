<?php

class Etudiant
{
    private ?string $idCompte;
    private ?string $nom;
    private ?string $prenom;
    private ?string $adresse;
    private ?string $numTel;
    private ?string $lienCV;


    public function __construct(?string $email = null, ?string $prenom = null, ?string $nom = null)
    {
        $this->email = $email;
        $this->prenom = $prenom;
        $this->nom = $nom;
    }

    /**********************************************************************************************************
                                             Getters
    ***********************************************************************************************************/

    public function getIdCompte(): ?string
    {
        return $this->idCompte;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function getNumTel(): ?string
    {
        return $this->numTel;
    }

    public function getLienCV(): ?string
    {
        return $this->lienCV;
    }

    /**********************************************************************************************************
                                             Setters
    ***********************************************************************************************************/

    public function setIdCompte(?string $idCompte): void
    {
        $this->idCompte = $idCompte;
    }

    public function setNom(?string $nom): void
    {
        $this->nom = $nom;
    }

    public function setPrenom(?string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function setAdresse(?string $adresse): void
    {
        $this->adresse = $adresse;
    }

    public function setNumTel(?string $numTel): void
    {
        $this->numTel = $numTel;
    }

    public function setLienCV(?string $lienCV): void
    {
        $this->lienCV = $lienCV;
    }

    

    
}
