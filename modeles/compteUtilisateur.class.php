<?php

/**
 * Types de comptes disponibles sur l'application Alternos.
 */
enum TypeCompte: string
{
    /** Compte destiné à un étudiant. */
    case ETUDIANT = 'etudiant';

    /** Compte destiné à une entreprise. */
    case ENTREPRISE = 'entreprise';
}

/**
 * Classe CompteUtilisateur
 *
 * Cette classe représente un compte utilisateur de l'application Alternos.
 * Elle permet de gérer les informations communes à tous les utilisateurs,
 * notamment leur identifiant, leur adresse e-mail, leur mot de passe et
 * leur type de compte.
 */
class CompteUtilisateur
{
    /** @var int|null Identifiant du compte utilisateur. */
    private ?int $id;

    /** @var string|null Adresse e-mail du compte utilisateur. */
    private ?string $email;

    /** @var string|null Mot de passe du compte utilisateur. */
    private ?string $password;

    /** @var TypeCompte|null Type du compte utilisateur. */
    private ?TypeCompte $typeCompte;

    /**
     * Constructeur
     *
     * Le constructeur initialise les attributs du compte utilisateur.
     *
     * @param int|null $id Identifiant du compte utilisateur.
     * @param string|null $email Adresse e-mail du compte utilisateur.
     * @param string|null $password Mot de passe du compte utilisateur.
     * @param TypeCompte|null $typeCompte Type du compte utilisateur.
     */
    public function __construct(?string $email = null, ?string $password = null, ?TypeCompte $typeCompte = null)
    {
        $this->email = $email;
        $this->password = $password;
        $this->typeCompte = $typeCompte;
    }


    /**********************************************************************************************************
                                             Getters
    ***********************************************************************************************************/
    /**
     * Getter pour l'identifiant du compte utilisateur
     *
     * @return int|null Identifiant du compte utilisateur.
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Getter pour l'adresse e-mail
     *
     * @return string|null Adresse e-mail du compte utilisateur.
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }


    /**
     * Getter pour le mot de passe
     *
     * @return string|null Mot de passe du compte utilisateur.
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    /**
     * Getter pour le type de compte
     *
     * @return TypeCompte|null Type du compte utilisateur.
     */
    public function getTypeCompte(): ?TypeCompte
    {
        return $this->typeCompte;
    }

    /**********************************************************************************************************
                                             Setters
    ***********************************************************************************************************/

    /**
     * Setter pour l'identifiant
     *
     * @param int|null $id Identifiant du compte utilisateur.
     * @return void
     */
    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    /**
     * Setter pour l'adresse e-mail
     *
     * @param string|null $email Adresse e-mail du compte utilisateur.
     * @return void
     */
    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    /**
     * Setter pour le mot de passe
     *
     * @param string|null $password Mot de passe du compte utilisateur.
     * @return void
     */
    public function setPassword(?string $password): void
    {
        $this->password = $password;
    }

    /**
     * Setter pour le type de compte
     *
     * @param TypeCompte|null $typeCompte Type du compte utilisateur.
     * @return void
     */
    public function setTypeCompte(?TypeCompte $typeCompte): void
    {
        $this->typeCompte = $typeCompte;
    }
 
}
