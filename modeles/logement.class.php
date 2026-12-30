<?php

class Logement
{
    private int $id;
    private string $adresse;
    private ?string $lienPhotos;
    private ?string $numTelProprio;
    private ?string $emailProprio;
    private float $loyer;

    public function __construct(int $pId = 0, string $pAdresse = '', ?string $pLienPhotos = null, ?string $pNumTelProprio = null, ?string $pEmailProprio = null, float $pLoyer = 0.0)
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

    public function getAdresse(): string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): void
    {
        $this->adresse = $adresse;
    }

    public function getLienPhotos(): ?string
    {
        return $this->lienPhotos;
    }

    public function setLienPhotos(?string $lienPhotos): void
    {
        $this->lienPhotos = $lienPhotos;
    }

    public function getNumTelProprio(): ?string
    {
        return $this->numTelProprio;
    }

    public function setNumTelProprio(?string $numTelProprio): void
    {
        $this->numTelProprio = $numTelProprio;
    }

    public function getEmailProprio(): ?string
    {
        return $this->emailProprio;
    }

    public function setEmailProprio(?string $emailProprio): void
    {
        $this->emailProprio = $emailProprio;
    }

    public function getLoyer(): float
    {
        return $this->loyer;
    }

    public function setLoyer(float $loyer): void
    {
        $this->loyer = $loyer;
    }

}