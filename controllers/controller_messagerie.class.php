<?php

class ControllerMessagerie extends Controller
{
    public function __construct(\Twig\Loader\FilesystemLoader $loader, \Twig\Environment $twig)
    {
        parent::__construct($loader, $twig);
    }

    // Affiche la liste des discussions et les messages de la personne choisie
    public function lister(): void
    {
        // L'utilisateur connecté vient de la session
        if (!isset($_SESSION['login'])) {
            header('Location: pageConnexion.php');
            exit;
        }
        $userEmail = $_SESSION['login'];

        $managerMessage = new MessageDAO($this->getPdo());
        $managerEntreprise = new EntrepriseDAO($this->getPdo());
        $managerEtudiant = new EtudiantDAO($this->getPdo());

        // Les personnes avec qui l'utilisateur a discuté
        $tousLesMessages = $managerMessage->findAllByEmail($userEmail);
        $conversations = [];
        foreach ($tousLesMessages as $message) {
            if ($message->getEmailExpediteur() == $userEmail) {
                $autre = $message->getEmailDestinataire();
            } else {
                $autre = $message->getEmailExpediteur();
            }

            // On ignore les messages sans personne valide ou envoyés à soi-même
            if ($autre == null || $autre == '' || $autre == $userEmail) {
                continue;
            }

            if (!isset($conversations[$autre])) {
                // c'est une entreprise ou un étudiant
                $entreprise = $managerEntreprise->findByEmail($autre);
                if ($entreprise != null) {
                    $nom = $entreprise->getNom();
                } else {
                    $etudiant = $managerEtudiant->findByEmail($autre);
                    if ($etudiant != null) {
                        $nom = trim($etudiant->getPrenom() . ' ' . $etudiant->getNom());
                    } else {
                        $nom = $autre;
                    }
                }
                // Si le nom est vide, on affiche l'adresse mail
                if ($nom == null || $nom == '') {
                    $nom = $autre;
                }
                $conversations[$autre] = ['email' => $autre, 'nom' => $nom];
            }
        }

        // La personne choisie dans l'adresse
        if (isset($_GET['email']) && is_string($_GET['email'])) {
            $emailChoisi = $_GET['email'];
        } else {
            $emailChoisi = '';
        }
        // Si aucune discussion n'est choisie, on ouvre la plus récente (la première de la liste)
        if ($emailChoisi == '' && count($conversations) > 0) {
            $premier = array_key_first($conversations);
            header('Location: index.php?controller=messagerie&methode=lister&email=' . urlencode($premier));
            exit;
        }

        $destinataireNom = '';
        $messages = [];
        if ($emailChoisi != '') {
            if (isset($conversations[$emailChoisi])) {
                $destinataireNom = $conversations[$emailChoisi]['nom'];
            } else {
                $destinataireNom = $emailChoisi;
            }
            $messages = $managerMessage->findConversation($userEmail, $emailChoisi);
        }

        $template = $this->getTwig()->load('page_messagerie.html.twig');
        echo $template->render([
            'conversations' => $conversations,
            'email_choisi' => $emailChoisi,
            'destinataire_nom' => $destinataireNom,
            'messages' => $messages,
            'user_email' => $userEmail
        ]);
    }

    // Enregistre un message envoyé par le formulaire, puis revient sur la discussion
    public function envoyer(): void
    {
        // L'utilisateur connecté vient de la session
        if (!isset($_SESSION['login'])) {
            header('Location: pageConnexion.php');
            exit;
        }
        $userEmail = $_SESSION['login'];

        if (isset($_POST['email_destinataire']) && is_string($_POST['email_destinataire'])) {
            $emailDestinataire = $_POST['email_destinataire'];
        } else {
            $emailDestinataire = '';
        }
        if (isset($_POST['message']) && is_string($_POST['message'])) {
            $texte = trim($_POST['message']);
        } else {
            $texte = '';
        }

        // Le message doit avoir un destinataire (autre que soi), un texte non vide et de 1000 caractères au plus
        if ($emailDestinataire != '' && $emailDestinataire != $userEmail && $texte != '' && mb_strlen($texte) <= 1000) {

            // Le destinataire doit exister : une entreprise ou un étudiant
            $managerEntreprise = new EntrepriseDAO($this->getPdo());
            $managerEtudiant = new EtudiantDAO($this->getPdo());
            $destinataireExiste = $managerEntreprise->findByEmail($emailDestinataire) != null
                || $managerEtudiant->findByEmail($emailDestinataire) != null;

            if ($destinataireExiste) {
                $message = new Message($userEmail, $emailDestinataire, $texte);
                $managerMessage = new MessageDAO($this->getPdo());
                $managerMessage->insert($message);
            }
        }

        header('Location: index.php?controller=messagerie&methode=lister&email=' . urlencode($emailDestinataire));
        exit;
    }

    
}