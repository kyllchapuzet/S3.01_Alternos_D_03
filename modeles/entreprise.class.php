<?php

class Entreprise
{
    private ?string $email;
    private ?string $nom;
    private ?string $domaine;
    private ?int $nbEmployes;
    private ?string $description;
    private ?string $logo;

    public function __construct(
        ?string $email = null,
        ?string $nom = null,
        ?string $domaine = null,
        ?int $nbEmployes = null,
        ?string $description = null,
        ?string $logo = null
    ) {
        $this->email = $email;
        $this->nom = $nom;
        $this->domaine = $domaine;
        $this->nbEmployes = $nbEmployes;
        $this->description = $description;
        $this->logo = $logo;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): void
    {
        $this->nom = $nom;
    }

    public function getDomaine(): ?string
    {
        return $this->domaine;
    }

    public function setDomaine(?string $domaine): void
    {
        $this->domaine = $domaine;
    }

    public function getNbEmployes(): ?int
    {
        return $this->nbEmployes;
    }

    public function setNbEmployes(?int $nbEmployes): void
    {
        $this->nbEmployes = $nbEmployes;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function getLogo(): ?string
    {
        return $this->logo;
    }

    public function setLogo(?string $logo): void
    {
        $this->logo = $logo;
    }
}