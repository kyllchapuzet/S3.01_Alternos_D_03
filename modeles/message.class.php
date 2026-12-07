<?php

class Message
{
    private ?string $emailExpediteur;
    private ?string $emailDestinataire;
    private ?string $contenu;
    private ?string $dateEnvoi;

    public function __construct(?string $emailExpediteur = null, ?string $emailDestinataire = null, ?string $contenu = null, ?string $dateEnvoi = null)
    {
        $this->emailExpediteur = $emailExpediteur;
        $this->emailDestinataire = $emailDestinataire;
        $this->contenu = $contenu;
        $this->dateEnvoi = $dateEnvoi;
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
}
