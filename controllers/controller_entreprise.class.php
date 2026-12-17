<?php

class ControllerEntreprise extends Controller
{
    public function __construct(\Twig\Loader\FilesystemLoader $loader, \Twig\Environment $twig)
    {
        parent::__construct($loader, $twig);
    }

    public function afficherProfil(): void
    {
        if (!isset($_SESSION['login']) || !is_string($_SESSION['login'])) {
            header('Location: pageConnexion.php');
            return;
        }

        $compte = (new CompteUtilisateurDAO($this->getPdo()))->findByEmail($_SESSION['login']);
        if ($compte === null || $compte->getTypeCompte() !== TypeCompte::ENTREPRISE) {
            header('Location: index.php');
            return;
        }

        $entreprises = (new EntrepriseDAO($this->getPdo()))->findAllByCompteUtilisateur((string) $compte->getId());
        if ($entreprises === []) {
            http_response_code(404);
            return;
        }

        $profil = $entreprises[0];
        echo $this->getTwig()->render('pageInformationEntreprise.html.twig', [
            'entreprise' => [
                'email' => $compte->getEmail(),
                'nom' => $profil->getNom(),
                'domaine' => $profil->getDomaine(),
                'nbEmployes' => $profil->getNbEmployes(),
                'description' => $profil->getDescription(),
                'logo' => $profil->getLogo(),
                'Latitude' => null,
                'Longitude' => null
            ]
        ]);
    }

    public function modifierProfil(): void
    {
        if (!isset($_SESSION['login']) || !is_string($_SESSION['login'])) {
            header('Location: pageConnexion.php');
            return;
        }

        $compte = (new CompteUtilisateurDAO($this->getPdo()))->findByEmail($_SESSION['login']);
        if ($compte === null || $compte->getTypeCompte() !== TypeCompte::ENTREPRISE) {
            header('Location: index.php');
            return;
        }

        $entreprises = (new EntrepriseDAO($this->getPdo()))->findAllByCompteUtilisateur((string) $compte->getId());
        if ($entreprises === []) {
            header('Location: index.php?controller=entreprise&methode=remplirProfil');
            return;
        }

        echo $this->getTwig()->render('pageCompletionProfil.html.twig', [
            'success' => false,
            'statut' => 'entreprise',
            'mode' => 'modifier',
            'entreprise' => $entreprises[0]
        ]);
    }

    public function remplirProfil(): void
    {
        if (!isset($_SESSION['login']) || !is_string($_SESSION['login'])) {
            header('Location: pageConnexion.php');
            return;
        }

        $compte = (new CompteUtilisateurDAO($this->getPdo()))->findByEmail($_SESSION['login']);
        if ($compte === null || $compte->getTypeCompte() !== TypeCompte::ENTREPRISE) {
            header('Location: index.php');
            return;
        }

        if ((new EntrepriseDAO($this->getPdo()))->findAllByCompteUtilisateur((string) $compte->getId()) !== []) {
            header('Location: index.php?controller=entreprise&methode=modifierProfil');
            return;
        }

        echo $this->getTwig()->render('pageCompletionProfil.html.twig', [
            'success' => false,
            'statut' => 'entreprise',
            'mode' => 'remplir'
        ]);
    }
}