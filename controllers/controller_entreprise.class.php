<?php

class ControllerEntreprise extends Controller{
    public function __construct(\Twig\Loader\FilesystemLoader $loader, \Twig\Environment $twig){
        parent::__construct($loader, $twig);
    }

    public function afficher(){
        //recupération de l'email de l'entreprise
        $mailEntreprise = $_GET['email'];

        //recupération des informations de l'entreprise
        $managerEntreprise = new EntrepriseDAO($this->getPdo());
        $entreprise = $managerEntreprise->findInformationsEntreprise($mailEntreprise);

        //Choix du template
        $template = $this->getTwig()->load('pageInformationEntreprise.html.twig');

        //Affichage de la page
        echo $template->render(array(
            'entreprise' => $entreprise
        ));
    }

}

?>