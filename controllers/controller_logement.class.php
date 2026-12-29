<?php

class ControllerLogement extends Controller{
    public function __construct(\Twig\Loader\FilesystemLoader $loader, \Twig\Environment $twig){
        parent::__construct($loader, $twig);
    }

    public function lister(){
        $managerLogement = new LogementDao($this->getPdo());
        $logements = $managerLogement->findAll();

        $template = $this->getTwig()->load('logementsProximite.html.twig');

        echo $template->render(array(
            'logements' => $logements
        ));
    }
}