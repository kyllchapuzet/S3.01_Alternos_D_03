<?php
// Description : Classe adresse, qui est un attribut de plusieurs autres objets
// Auteur de la dernière modification : Hild Maxime
// Date de la dernière modification : 10/12/2026

// Description : Classe adresse, qui est un attribut de plusieurs autres objets
// Auteur de la dernière modification : Hild Maxime
// Date de la dernière modification : 10/12/2026

class Adresse
{
    private ?int $id;
    private ?float $longitude;
    private ?float $latitude;
    private ?int $numero;
    private ?string $rue;
    private ?string $ville;
    private ?string $departement;

    
    public function __construct(?int $pId, ?float $pLongitude, ?float $pLatitude, ?int $pNumero, ?string $pRue, ?string $pVille, ?string $pDepartement)
    {
        $this->id = $pId;
        $this->longitude = $pLongitude;
        $this->latitude = $pLatitude;
        $this->numero = $pNumero;
        $this->rue = $pRue;
        $this->ville = $pVille;
        $this->departement = $pDepartement;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getLongitude(): ?float
    {
        return $this->longitude;
    }

    public function setLongitude(?float $longitude): void
    {
        $this->longitude = $longitude;
    }

    public function getLatitude(): ?float
    {
        return $this->latitude;
    }

    public function setLatitude(?float $latitude): void
    {
        $this->latitude = $latitude;
    }

    public function getNumero(): ?int
    {
        return $this->numero;
    }

    public function setNumero(?int $numero): void
    {
        $this->numero = $numero;
    }

    public function getRue(): ?string
    {
        return $this->rue;
    }

    public function setRue(?string $rue): void
    {
        $this->rue = $rue;
    }

    public function getVille(): ?string
    {
        return $this->ville;
    }

    public function setVille(?string $ville): void
    {
        $this->ville = $ville;
    }

    public function getDepartement(): ?string
    {
        return $this->departement;
    }

    public function setDepartement(?string $departement): void
    {
        $this->departement = $departement;
    }

}

?>