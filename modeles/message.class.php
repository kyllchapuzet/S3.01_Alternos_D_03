<?php

class Message
{
    private ?int $identifiant;
    private ?string $emailExpediteur;
    private ?string $emailDestinataire;
    private ?string $contenu;
    private ?string $dateEnvoi;

    public function __construct(?string $emailExpediteur = null, ?string $emailDestinataire = null, ?string $contenu = null, ?string $dateEnvoi = null, ?int $identifiant = null)
    {
        $this->emailExpediteur = $emailExpediteur;
        $this->emailDestinataire = $emailDestinataire;
        $this->contenu = $contenu;
        $this->dateEnvoi = $dateEnvoi;
        $this->identifiant = $identifiant;
    }

    public function getEmailExpediteur(): ?string
    {
        return $this->emailExpediteur;
    }

    public function setEmailExpediteur(?string $emailExpediteur): void
    {
        $this->emailExpediteur = $emailExpediteur;
    }

    public function getEmailDestinataire(): ?string
    {
        return $this->emailDestinataire;
    }

    public function setEmailDestinataire(?string $emailDestinataire): void
    {
        $this->emailDestinataire = $emailDestinataire;
    }

    public function getContenu(): ?string
    {
        return $this->contenu;
    }

    public function setContenu(?string $contenu): void
    {
        $this->contenu = $contenu;
    }

    public function getDateEnvoi(): ?string
    {
        return $this->dateEnvoi;
    }

    public function setDateEnvoi(?string $dateEnvoi): void
    {
        $this->dateEnvoi = $dateEnvoi;
    }
    public function getIdMessage(): ?int
{
    return $this->identifiant;
}

public function setIdMessage(?int $idMessage): void
{
    $this->identifiant = $idMessage;
}
}
