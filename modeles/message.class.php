<?php

class Message
{
    private int $id;
    private int $emailExpediteur;
    private int $emailDestinataire;
    private string $contenu;
    private string $dateEnvoi;

    public function __construct(int $pId = 0, string $pEmailExpediteur = "", string $pEmailDestinataire = "", string $pContenu = "", string $pDateEnvoi = "")
    {
        $this->id = $pId;
        $this->emailExpediteur = $pEmailExpediteur;
        $this->emailDestinataire = $pEmailDestinataire;
        $this->contenu = $pContenu;
        $this->dateEnvoi = $pDateEnvoi;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }



    public function getEmailExpediteur(): string
    {
        return $this->emailExpediteur;
    }

    public function setEmailExpediteur(string $emailExpediteur): void
    {
        $this->emailExpediteur = $emailExpediteur;
    }



    public function getIdDestinataire(): int
    {
        return $this->emailDestinataire;
    }

    public function setIdDestinataire(string $emailDestinataire): void
    {
        $this->emailDestinataire = $emailDestinataire;
    }



    public function getContenu(): string
    {
        return $this->contenu;
    }

    public function setContenu(string $contenu): void
    {
        $this->contenu = $contenu;
    }



    public function getDateEnvoi(): string
    {
        return $this->dateEnvoi;
    }

    public function setDateEnvoi(string $dateEnvoi): void
    {
        $this->dateEnvoi = $dateEnvoi;
    }

}

?>