<!-- Description : dao de la classe adresse, qui est un attribut de plusieurs autres objets -->
<!-- Auteur de la dernière modification : Hild Maxime -->
<!-- Date de la dernière modification : 09/12/2026 -->

<?php

class AdresseDAO
{
    private ?PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo;
    }

    public function getPdo(): ?PDO
    {
        return $this->pdo;
    }

    public function setPdo(?PDO $pdo): void
    {
        $this->pdo = $pdo;
    }
}

?>