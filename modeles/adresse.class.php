<?php

class Adresse
{
    private ?int $id;
    private ?float $longitude;
    private ?float $latitude;
    private ?int $numero;
    private ?string $rue;
    private ?string $ville;
    private ?string $departement;

    
    public function __construct(?int $pId = null, ?float $pLongitude = null, ?float $pLatitude = null, ?int $pNumero = null, ?string $pRue, ?string $pVille, ?string $pDepartement)
    {
        $this->id = $pId;
        $this->longitude = $pLongitude;
        $this->latitude = $pLatitude;
        $this->numero = $pNumero;
        $this->rue = $pRue;
        $this->ville = $pVille;
        $this->departement = $pDepartement;
    }



}


?>