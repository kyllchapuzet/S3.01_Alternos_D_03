<?php

enum TypeCompte: string
{
    case ETUDIANT = 'etudiant';
    case ENTREPRISE = 'entreprise';
}

class CompteUtilisateur
{
    private ?int $id;
    private ?string $email;
    private ?string $password;
    private ?TypeCompte $typeCompte;

    public function __construct(?int $id = null, ?string $email = null, ?string $password = null, ?TypeCompte $typeCompte = null)
    {
        $this->id = $id;
        $this->email = $email;
        $this->password = $password;
        $this->typeCompte = $typeCompte;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(?string $password): void
    {
        $this->password = $password ;
    }

    public function getTypeCompte(): ?TypeCompte
    {
        return $this->typeCompte;
    }   
}
