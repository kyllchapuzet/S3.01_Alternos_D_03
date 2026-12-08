<?php
require_once 'include.php';

if (isset($_GET['controller'])) {
    $controllerName = $_GET['controller'];
} else {
    $controllerName = '';
}

if (isset($_GET['methode'])) {
    $methode = $_GET['methode'];
} else {
    $methode = '';
}

// Aucun paramètre : page d'accueil
if ($controllerName == '' && $methode == '') {
    echo $twig->render('index.html.twig');
    exit;
}

try {
    if ($controllerName == '') {
        throw new Exception("Le contrôleur n'est pas défini");
    }
    if ($methode == '') {
        throw new Exception("La méthode n'est pas définie");
    }

    $controller = ControllerFactory::getController($controllerName, $loader, $twig);
    $controller->call($methode);
} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}