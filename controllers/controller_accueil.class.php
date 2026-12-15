<?php

class ControllerAccueil extends Controller
{
    public function afficher(): void
    {
        echo $this->getTwig()->render('index.html.twig');
    }
}