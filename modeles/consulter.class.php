<?php

class Consulter 
{
    private string $emailEtudiant;
    private string $identifiantLogement;

    public function __construct(string $emailEtudiant = null, string $identifiantLogement = null)
    {
        $this->emailEtudiant = $emailEtudiant;
        $this->identifiantLogement = $identifiantLogement;
    }
    
    public function getemailEtudiant ()
    {
        return $this->emailEtudiant;
    }

    public function setemailEtudiant (string $emailEtudiant)
    {
        $this->emailEtudiant = $emailEtudiant;
    }


    public function getidentifiantLogement ()
    
    {
        return $this->identifiantLogement;
    }


    public function setidentifiantLogement (string $identifiantLogement)
    {
        $this->identifiantLogement = $identifiantLogement;
    }
}