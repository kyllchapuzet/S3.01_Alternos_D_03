<?php

class ControllerEntreprise extends Controller{
    public function __construct(\Twig\Environment $twig, \Twig\Loader\FilesystemLoader $loader)(
        parent::__construct($twig, $loader);
    )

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