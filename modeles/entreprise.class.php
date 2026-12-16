<?php

class Entreprise
{
    private ?string $id;
    private ?string $nom;
    private ?string $domaine;
    private ?int $nbEmployes;
    private ?string $description;
    private ?string $logo;
    private ?string $idCompte;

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

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function getDomaine(): ?string
    {
        return $this->domaine;
    }


    public function getNbEmployes(): ?int
    {
        return $this->nbEmployes;
    }


    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getLogo(): ?string
    {
        return $this->logo;
    }

    public function getIdCompte(): ?string
    {
        return $this->idCompte;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function setNom(?string $nom): void
    {
        $this->nom = $nom;
    }

    public function setDomaine(?string $domaine): void
    {
        $this->domaine = $domaine;
    }

    public function setNbEmployes(?int $nbEmployes): void
    {
        $this->nbEmployes = $nbEmployes;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function setLogo(?string $logo): void
    {
        $this->logo = $logo;
    }

    public function setIdCompte(?string $idCompte): void
    {
        $this->idCompte = $idCompte;
    }

}