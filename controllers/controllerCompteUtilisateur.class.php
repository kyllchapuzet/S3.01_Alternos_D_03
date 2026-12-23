<?php
class ControllerCompteUtilisateur extends Controller
{
    private function afficherErreur(string $message): void
    {
        echo $this->getTwig()->render('pageConnexion.html.twig', [
            'erreur' => $message,
            'successMessage' => null
        ]);
    }

    public function estRobuste(): bool
    {

    }

    public function creationCompte(): void
    {

    }

    public function connexion(): void
    {
        if ($email === '' || $motDePasse === '') {
            $this->afficherErreur("Veuillez renseigner votre adresse e-mail et votre mot de passe.");
            return;
        }

        if (findByEmail($_POST['email']) == null)
        {
            this->afficherErreur("Erreur : L'adresse email n'existe pas.");
        }

        else if (verifieCorrespondance($_POST['email'], $_POST['password']) == false)
        {
            this->afficherErreur("Erreur : Le mot de passe est incorrect.");
        }

        else
        {
            $_SESSION['email'] = $_POST['email'];
            header('Location: index.php');
            exit;
        }
    }

    public function deconnexion(): void
    {
        session_unset();
        session_destroy();
        header('Location: index.php');
        exit;

    }

}
?>