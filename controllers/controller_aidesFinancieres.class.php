<?php

class ControllerAidesFinancieres extends Controller
{
    public function __construct(\Twig\Loader\FilesystemLoader $loader, \Twig\Environment $twig)
    {
        parent::__construct($loader, $twig);
    }

    // Affiche la page des aides financières (bourses, logements, stagiaires/alternants)
    public function afficher(): void
    {
        $template = $this->getTwig()->load('aidesFinancieres.html.twig');
        echo $template->render();
    }
}


?>