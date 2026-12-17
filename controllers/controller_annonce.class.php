<?php

class ControllerAnnonce extends Controller
{
    public function __construct(\Twig\Loader\FilesystemLoader $loader, \Twig\Environment $twig)
    {
        parent::__construct($loader, $twig);
    }

    // Valeurs vides du formulaire
    private function champsVides(): array
    {
        return [
            'titre' => '',
            'posteRecherche' => '',
            'description' => '',
            'salaire' => '',
            'typeDeContrat' => '',
            'numero' => '',
            'rue' => '',
            'ville' => '',
            'departement' => ''
        ];
    }

    // Vérifie qu'une entreprise est connectée et retourne son email
    private function emailEntrepriseConnectee(): string
    {
        if (!isset($_SESSION['login'])) {
            header('Location: index.php?controller=Authentification&methode=afficher&retour=1');
            exit;
        }
        $email = $_SESSION['login'];

        // Le compte doit exister et être de type "entreprise"
        $managerCompte = new CompteUtilisateurDAO($this->getPdo());
        $compte = $managerCompte->findByEmail($email);
        if ($compte == null || $compte->getTypeCompte() != TypeCompte::ENTREPRISE) {
            header('Location: index.php');
            exit;
        }
        return $email;
    }

    // Étape 1 : affiche le formulaire vide
    public function afficherFormulaire(): void
    {

    // Seule une entreprise connectée peut voir le formulaire
        $this->emailEntrepriseConnectee();
        $template = $this->getTwig()->load('creation_annonce.html.twig');
        echo $template->render([
            'erreurs' => [],
            'valeurs' => $this->champsVides(),
            'succes' => false
        ]);
    }

    // Étape 2 : traite le formulaire et enregistre l'adresse puis l'annonce
    public function creer(): void
    {
        // Seule une entreprise connectée peut publier
        $emailEntreprise = $this->emailEntrepriseConnectee();

        $erreurs = [];
        $succes = false;
        $valeurs = $this->champsVides();

        // Lecture des champs envoyés
        foreach ($valeurs as $champ => $vide) {
            if (isset($_POST[$champ]) && is_string($_POST[$champ])) {
                $valeurs[$champ] = trim($_POST[$champ]);
            }
        }

        // Validation côté serveur
        if ($valeurs['titre'] == '' || mb_strlen($valeurs['titre']) > 255) {
            $erreurs[] = "Le titre est obligatoire (255 caractères maximum).";
        }
        if ($valeurs['posteRecherche'] == '' || mb_strlen($valeurs['posteRecherche']) > 255) {
            $erreurs[] = "Le poste recherché est obligatoire (255 caractères maximum).";
        }
        if ($valeurs['description'] == '' || mb_strlen($valeurs['description']) > 8000) {
            $erreurs[] = "La description est obligatoire (8000 caractères maximum).";
        }
        if (!is_numeric($valeurs['salaire']) || $valeurs['salaire'] < 0 || $valeurs['salaire'] > 99999) {
            $erreurs[] = "Le salaire doit être un nombre positif.";
        }
        if (!in_array($valeurs['typeDeContrat'], ['Stage', 'Alternance', 'CDI', 'CDD'])) {
            $erreurs[] = "Le type de contrat n'est pas valide.";
        }
        if (!is_numeric($valeurs['numero']) || $valeurs['numero'] < 0) {
            $erreurs[] = "Le numéro de rue doit être un nombre positif.";
        }
        if ($valeurs['rue'] == '' || mb_strlen($valeurs['rue']) > 255) {
            $erreurs[] = "La rue est obligatoire.";
        }
        if ($valeurs['ville'] == '' || mb_strlen($valeurs['ville']) > 255) {
            $erreurs[] = "La ville est obligatoire.";
        }
        if ($valeurs['departement'] == '' || mb_strlen($valeurs['departement']) > 255) {
            $erreurs[] = "Le département est obligatoire.";
        }

        // Enregistrement si tout est correct
        if (count($erreurs) == 0) {
            $managerAdresse = new AdresseDAO($this->getPdo());

            $adresse = new Adresse(null, 0, 0, (int) $valeurs['numero'], $valeurs['rue'], $valeurs['ville'], $valeurs['departement']);
            $idAdresse = $managerAdresse->insert($adresse);

            $managerAnnonce = new AnnonceDAO($this->getPdo());
            $annonce = new Annonce('', $valeurs['titre'], $valeurs['description'], (int) $valeurs['salaire'], $valeurs['typeDeContrat'], true, $emailEntreprise, (string) $idAdresse, $valeurs['posteRecherche']);
            $managerAnnonce->insert($annonce);

            $succes = true;
            $valeurs = $this->champsVides();
        }

        $template = $this->getTwig()->load('creation_annonce.html.twig');
        echo $template->render([
            'erreurs' => $erreurs,
            'valeurs' => $valeurs,
            'succes' => $succes
        ]);
    }
}