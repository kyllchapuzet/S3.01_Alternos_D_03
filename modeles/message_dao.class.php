<?php

class MessageDAO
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

    // Tous les messages envoyés ou reçus par un utilisateur 
    public function findAllByEmail(string $email): array
    {
        $sql = "SELECT emailExpediteur, emailDestinataire, Contenu, dateEnvoi
                FROM Message
                WHERE emailExpediteur = :emailExpediteur OR emailDestinataire = :emailDestinataire
                ORDER BY dateEnvoi DESC";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':emailExpediteur' => $email, ':emailDestinataire' => $email]);
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $tableau = $pdoStatement->fetchAll();
        return $this->hydrateAll($tableau);
    }

    // Les messages échangés entre deux personnes
    public function findConversation(string $emailA, string $emailB): array
    {
        $sql = "SELECT emailExpediteur, emailDestinataire, Contenu, dateEnvoi
                FROM Message
                WHERE (emailExpediteur = :emailA1 AND emailDestinataire = :emailB1)
                   OR (emailExpediteur = :emailB2 AND emailDestinataire = :emailA2)
                ORDER BY dateEnvoi ASC";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':emailA1' => $emailA,
            ':emailB1' => $emailB,
            ':emailB2' => $emailB,
            ':emailA2' => $emailA
        ]);
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $tableau = $pdoStatement->fetchAll();
        return $this->hydrateAll($tableau);
    }

    public function insert(Message $message): void
    {
        $sql = "INSERT INTO Message (emailExpediteur, emailDestinataire, Contenu)
                VALUES (:emailExpediteur, :emailDestinataire, :contenu)";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([
            ':emailExpediteur' => $message->getEmailExpediteur(),
            ':emailDestinataire' => $message->getEmailDestinataire(),
            ':contenu' => $message->getContenu()
        ]);
    }

    public function hydrate(array $tableauAssoc): ?Message
    {
        $message = new Message();
        $message->setEmailExpediteur($tableauAssoc['emailExpediteur']);
        $message->setEmailDestinataire($tableauAssoc['emailDestinataire']);
        $message->setContenu($tableauAssoc['Contenu']);
        $message->setDateEnvoi($tableauAssoc['dateEnvoi']);
        return $message;
    }

    public function hydrateAll(array $tableau): array
    {
        $listeMessages = [];
        foreach ($tableau as $tableauAssoc) {
            $listeMessages[] = $this->hydrate($tableauAssoc);
        }
        return $listeMessages;
    }
}
