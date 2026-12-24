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

    public function estRobuste(string $password): bool
    {
        $regex =
            '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/D';
        return preg_match($regex, $password) === 1;
    }

    public function creationDeCompte(): void
    {
        if (isset($_POST['statut'])) 
        {
            $_SESSION['statut'] = $_POST['statut'];

            echo $this->getTwig()->render('pageCreationDeCompte.html.twig', [
                'erreur' => null,
                'statut' => $_SESSION['statut']
            ]);
            return;
        }   

        $email = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['pwdConfirm'] ?? '';
        $statut = $_SESSION['statut'] ?? null;

        if ($statut ==='etudiant') {
            $statut = TypeCompte::ETUDIANT;
        } elseif ($statut === 'entreprise') {
            $statut = TypeCompte::ENTREPRISE;
        } else {
            $this->afficherErreur("Statut de compte invalide.");
            return;
        }


        if ($email === '' || $password === '' || $passwordConfirm === '') {
            $this->afficherErreur("Veuillez remplir tous les champs.");
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->afficherErreur("L'adresse e-mail n'est pas valide.");
            return;
        }

        if ($password !== $passwordConfirm) {
            $this->afficherErreur("Les mots de passe ne sont pas identiques.");
            return;
        }

        if (!$this->estRobuste($password)) {
            $this->afficherErreur("Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.");
            return;
            }


            $dao = new CompteUtilisateurDAO(Bd::getInstance()->getConnection());
        if ($dao->findByEmail($email) !== null) {
            $this->afficherErreur("Un compte avec cette adresse e-mail existe déjà.");
            return;
        }

        $salt = '$2y$07$usesomesillystringforsalt$';
        $passwordCrypte = crypt($password, $salt);

        $_SESSION['login'] = $email;
        $compteUtilisateur = new CompteUtilisateur($email, $passwordCrypte, $statut);
        $dao->insert($compteUtilisateur);

        $idCompteUtilisateur = $dao->findByEmail($email)->getId();

        if ($statut === TypeCompte::ETUDIANT) {
            $etudiantDAO = new EtudiantDAO(Bd::getInstance()->getConnection());
            $etudiant = new Etudiant(null, null, null, null, null, null, $idCompteUtilisateur);
            $etudiantDAO->insert($etudiant);
        } elseif ($statut === TypeCompte::ENTREPRISE) {
            $entrepriseDAO = new EntrepriseDAO(Bd::getInstance()->getConnection());
            $entreprise = new Entreprise(null, null, null, null, null, null, $idCompteUtilisateur);
            $entrepriseDAO->insert($entreprise);
        }

        header('Location: pageCompletionProfil.php');
        exit();

    }

public function connexion(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo $this->getTwig()->render('pageConnexion.html.twig', ['erreur' => null]);
        return;
    }

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $this->afficherErreur("Veuillez renseigner votre adresse e-mail et votre mot de passe.");
        return;
    }

    $dao = new CompteUtilisateurDAO(Bd::getInstance()->getConnection());
    $compte = $dao->findByEmail($email);

    if ($compte === null) {
        $this->afficherErreur("Erreur : L'adresse email n'existe pas.");
        return;
    }

    if (!$dao->verifieCorrespondance($email, $password)) {
        $this->afficherErreur("Erreur : Le mot de passe est incorrect.");
        return;
    }

    $_SESSION['login'] = $compte->getEmail();
    header('Location: index.php');
    exit;
}


public function completionProfil(): void
{
    $statut = $_SESSION['statut'] ?? null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $pdo = Bd::getInstance()->getConnection();
        $email = $_SESSION['login'] ?? null;
        $compte = (new CompteUtilisateurDAO($pdo))->findByEmail($email);
        $idCompte = $compte?->getId();

        if ($statut === 'etudiant') 
            {
                (new EtudiantDAO($pdo))->update(
                    $idCompte,
                    $_POST['nom'] ?? '',
                    $_POST['prenom'] ?? '',
                    $_POST['adresse'] ?? '',
                    $_POST['telephone'] ?? '');
            }
        elseif ($statut === 'entreprise') 
            {
                (new EntrepriseDAO($pdo))->update(
                    $idCompte,
                    $_POST['nom'] ?? '',
                    $_POST['domaine'] ?? '',
                    $_POST['nbEmployes']) ?? Null;
            } 
        header('Location: index.php?controller=CompteUtilisateur&methode=completionProfil&success=1');
        exit;
    }

    echo $this->getTwig()->render('pageCompletionProfil.html.twig', [
        'success' => isset($_GET['success']) && $_GET['success'] === '1',
        'statut' => $statut
    ]);
}

    public function choixTypeCompte(): void
    {
        echo $this->getTwig()->render('pageChoixTypeCompte.html.twig', [
            'erreur' => null,
            'statut' => $_SESSION['statut'] ?? null
        ]);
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