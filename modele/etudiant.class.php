<?php

class Etudiant
{
    private ?string $email;
    private ?string $prenom;
    private ?string $nom;

    public function __construct(?string $email = null, ?string $prenom = null, ?string $nom = null)
    {
        $this->email = $email;
        $this->prenom = $prenom;
        $this->nom = $nom;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(?string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): void
    {
        $this->nom = $nom;
    }
}
