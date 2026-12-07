<?php

class Bd
{
    private static ?Bd $instance = null;
    private ?PDO $pdo;

    private function __construct()
    {
        try {
            $this->pdo = new PDO(
                "mysql:host=" . $GLOBALS['config']['bd']['host'] . ";dbname=" . $GLOBALS['config']['bd']['name'] . ";charset=utf8mb4",
                $GLOBALS['config']['bd']['user'],
                $GLOBALS['config']['bd']['password']
            );
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Connexion à la base de données échouée : " . $e->getMessage());
        }
    }

    public static function getInstance(): Bd
    {
        if (self::$instance === null) {
            self::$instance = new Bd();
        }
        return self::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->pdo;
    }

    private function __clone()
    {
    }

    public function __wakeup()//transforme un objet en une chaîne de texte, pour le stocker ou le transmettre
    {
        throw new Exception("Un singleton ne doit pas être désérialisé");
    }
}