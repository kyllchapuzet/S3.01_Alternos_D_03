<?php

/**
 * Contrôleur de la classe Etudiant.
 * Gère la page « Infos personnelles » affichée après la création du compte.
 */
class ControllerEtudiant extends Controller
{
    public function __construct(\Twig\Loader\FilesystemLoader $loader, \Twig\Environment $twig)
    {
        parent::__construct($loader, $twig);
    }

    // Vérifie qu'un étudiant est connecté et retourne son email
    private function emailEtudiantConnecte(): string
    {
        if (!isset($_SESSION['login'])) {
            header('Location: index.php?controller=compteUtilisateur&methode=afficherConnexion&retour=1');
            exit;
        }
        $email = $_SESSION['login'];

        $managerEtudiant = new EtudiantDAO($this->getPdo());
        if ($managerEtudiant->findByEmail($email) == null) {
            header('Location: index.php');
            exit;
        }
        return $email;
    }

    // Étape 1 : affiche le formulaire de profil
    public function afficherProfil(): void
    {
        $this->emailEtudiantConnecte();

        $succes = isset($_GET['inscription']) && $_GET['inscription'] === 'reussie';
        $this->afficherPage(null, $succes);
    }

    // Étape 2 : enregistre le profil puis revient sur la page avec le message de réussite
    public function enregistrerProfil(): void
    {
        $email = $this->emailEtudiantConnecte();

        $champs = ['nom', 'prenom', 'adresse', 'telephone'];
        $valeurs = [];
        foreach ($champs as $champ) {
            $valeurs[$champ] = '';
            if (isset($_POST[$champ]) && is_string($_POST[$champ])) {
                $valeurs[$champ] = trim($_POST[$champ]);
            }
            if ($valeurs[$champ] == '' || mb_strlen($valeurs[$champ]) > 255) {
                $this->afficherPage("Tous les champs sont obligatoires (255 caractères maximum).", false);
                return;
            }
        }

        $managerEtudiant = new EtudiantDAO($this->getPdo());
        $managerEtudiant->updateProfil($email, $valeurs['nom'], $valeurs['prenom'], $valeurs['adresse'], $valeurs['telephone']);

        header('Location: index.php?controller=etudiant&methode=afficherProfil&inscription=reussie');
        exit;
    }

    private function afficherPage(?string $erreur, bool $succes): void
    {
        echo $this->getTwig()->render('pageCompletionProfil.html.twig', [
            'success' => $succes,
            'typeCompte' => 'etudiant',
            'erreur' => $erreur
        ]);
    }
}
