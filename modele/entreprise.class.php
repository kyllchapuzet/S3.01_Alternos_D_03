<?php

class Entreprise
{
    private ?string $email;
    private ?string $nom;

    public function __construct(?string $email = null, ?string $nom = null)
    {
        $this->email = $email;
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

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): void
    {
        $this->nom = $nom;
    }
}
