<?php
class Postuler{
    private ?string $emailEtudiant;
    private ?int $identifiantAnnonce;
    private ?string $date;

public function __construct(?string $emailEtudiant = null, ?int $identifiantAnnonce = null, ?string $date = null) {
        $this->emailEtudiant = $emailEtudiant;
        $this->identifiantAnnonce = $identifiantAnnonce;
        $this->date = $date;
    }


    /**
     * Get the value of emailEtudiant
     */ 
    public function getEmailEtudiant(): ?string 
    {
        return $this->emailEtudiant;
    }

    /**
     * Set the value of emailEtudiant
     *
     */ 
    public function setEmailEtudiant(?string $emailEtudiant): void
        {
            $this->emailEtudiant = $emailEtudiant;
        }

    /**
     * Get the value of identifiantAnnonce
     */ 
    public function getIdentifiantAnnonce(): ?int
    {
        return $this->identifiantAnnonce;
    }

    /**
     * Set the value of identifiantAnnonce
     *
     */ 
    public function setIdentifiantAnnonce(?int $identifiantAnnonce): void
        {
            $this->identifiantAnnonce = $identifiantAnnonce;
        }

    /**
     * Get the value of date
     */ 
    public function getDate(): ?string
    {
        return $this->date;
    }

    /**
     * Set the value of date
     *
     */ 
    public function setDate(?string $date): void
        {
            $this->date = $date;
        }
}
?>
