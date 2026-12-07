<?php

class Consulter 
{
    private string $emailEtudiant;
    private string $identifiantLogement;

    public function __construct(string $emailEtudiant = "", string $identifiantLogement = "")
    {
        $this->emailEtudiant = $pEmailEtudiant;
        $this->identifiantLogement = $pIdentifiantLogement;
    }
    
    public function getemailEtudiant ()
    {
        return $this->emailEtudiant;
    }

    public function setemailEtudiant (string $pEmailEtudiant)
    {
        $this->emailEtudiant = $pEmailEtudiant;
    }


    public function getidentifiantLogement ()
    
    {
        return $this->identifiantLogement;
    }


    public function setidentifiantLogement (string $pIdentifiantLogement)
    {
        $this->identifiantLogement = $pIdentifiantLogement;
    }
}