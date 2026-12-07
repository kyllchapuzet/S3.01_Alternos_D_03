<?php

class Logement
{
    private int $id;
    private string $adresse;
    private string $lienPhotos;
    private string $numTelProprio;
    private string $emailProprio;
    private double $loyer;

    public function __construct(int $pId = 0, string $pAdresse = "", string $pLienPhotos = "", string $pNumTelProprio = "", string $pEmailProprio = "", float $pLoyer = 0.0)
    {
        $this->id = $pId;
        $this->adresse = $pAdresse;
        $this->lienPhotos = $pLienPhotos;
        $this->numTelProprio = $pNumTelProprio;
        $this->emailProprio = $pEmailProprio;
        $this->loyer = $pLoyer;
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