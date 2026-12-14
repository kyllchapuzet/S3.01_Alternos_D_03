<!-- Description : Controller pour les aides financières -->
<!-- Auteur de la dernière modification : Hild Maxime -->
<!-- Date de la dernière modification : 14/12/2026 -->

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