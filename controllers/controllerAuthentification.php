<?php

class ControllerAuthentification extends Controller
{
    public function authentifier(): void
    {
        $email = trim($_POST['login'] ?? '');
        $motDePasse = $_POST['pwd'] ?? '';
        $statut = $_SESSION['statut'] ?? null;

        if ($email === '' || $motDePasse === '') {
            $this->afficherErreur("Veuillez renseigner votre adresse e-mail et votre mot de passe.");
            return;
        }

        $authentifie = false;

        switch ($statut) {
            case 'etudiant':
                $dao = new EtudiantDAO($this->getPdo());

                if ($dao->findByEmail($email) === null) {
                    $this->afficherErreur("Cette adresse e-mail ne correspond à aucun compte étudiant.");
                    return;
                }

                $authentifie = $dao->verifieCorrespondance($email, $motDePasse);
                break;

            case 'entreprise':
                $dao = new EntrepriseDAO($this->getPdo());

                if ($dao->findByEmail($email) === null) {
                    $this->afficherErreur("Cette adresse e-mail ne correspond à aucune entreprise.");
                    return;
                }

                $authentifie = $dao->verifieCorrespondance($email, $motDePasse);
                break;
        }

        if (!$authentifie) {
            $this->afficherErreur("Mot de passe incorrect.");
            return;
        }

        $_SESSION['login'] = $email;

        header('Location: index.php');
        exit;
    }

    private function afficherErreur(string $message): void
    {
        echo $this->getTwig()->render('pageConnexion.html.twig', [
            'erreur' => $message,
            'statut' => $_SESSION['statut'] ?? null,
            'successMessage' => null
        ]);
    }

    public function afficher(): void
    {
        if (isset($_GET['retour'])) {
            unset($_SESSION['statut']);
        }

        echo $this->getTwig()->render('pageConnexion.html.twig', [
            'erreur' => null,
            'statut' => $_SESSION['statut'] ?? null,
            'successMessage' => null
        ]);
    }

    public function choisirStatut(): void
    {
        $statut = $_POST['statut'] ?? null;

        if ($statut == 'etudiant' || $statut == 'entreprise') {
            echo $this->getTwig()->render('pageConnexion.html.twig', [
            'erreur' => null,
            'statut' => $statut,
            'successMessage' => null
        ]);
            
           $_SESSION['statut'] = $statut;
        }

        else {
            $this->afficherErreur("Statut invalide. Veuillez choisir 'etudiant' ou 'entreprise'.");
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