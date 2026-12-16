<?php

/**
 * Contrôleur responsable de l'authentification des utilisateurs.
 *
 * Cette classe gère l'affichage de la page de connexion, le choix du statut,
 * la vérification des identifiants et la déconnexion.
 */
class ControllerAuthentification extends Controller
{
    /**
     * Authentifie un étudiant ou une entreprise.
     *
     * Récupère les identifiants soumis par le formulaire, vérifie leur présence,
     * puis utilise le DAO correspondant au statut enregistré en session.
     *
     * @return void
     */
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

    /**
     * Affiche la page de connexion avec un message d'erreur.
     *
     * @param string $message Message d'erreur à transmettre au template.
     * @return void
     */
    private function afficherErreur(string $message): void
    {
        echo $this->getTwig()->render('pageConnexion.html.twig', [
            'erreur' => $message,
            'statut' => $_SESSION['statut'] ?? null,
            'successMessage' => null
        ]);
    }

    /**
     * Affiche la page de connexion.
     *
     * Supprime le statut enregistré en session lorsque l'utilisateur demande
     * à revenir à l'étape précédente.
     *
     * @return void
     */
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

    /**
     * Traite le statut choisi par l'utilisateur.
     *
     * Vérifie que le statut vaut « etudiant » ou « entreprise », puis l'enregistre
     * en session et affiche la page de connexion correspondante.
     *
     * @return void
     */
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

    /**
     * Déconnecte l'utilisateur courant.
     *
     * Supprime toutes les données de session, détruit la session puis redirige
     * l'utilisateur vers la page d'accueil.
     *
     * @return void
     */
    public function deconnexion(): void
    {
        session_unset();
        session_destroy();
        header('Location: index.php');
        exit;
    }
}