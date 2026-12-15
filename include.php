<?php
    session_start();

    //Ajout de l'autoload de composer
    require_once 'vendor/autoload.php';

    //Import de la classe Yaml (nécessite l'installation de symfony/yaml via Composer)
    use Symfony\Component\Yaml\Yaml;

    // Charger le fichier de configuration YAML
    $configFile = __DIR__ . '/config/config.yml';

    if (!file_exists($configFile)) {
        throw new Exception("Le fichier de configuration {$configFile} est introuvable.");
    }

    // Parser le fichier YAML pour le transformer en tableau associatif PHP
    $config = Yaml::parseFile($configFile);

    // Définir $config comme une variable globale pour que les paramètres
    // de l'application soient accessibles partout dans ton code
    $GLOBALS['config'] = $config;

    //Ajout de l'initialisation de twig
    require_once 'config/twig.php';

    $twig->addGlobal('session', $_SESSION);

    // Les modèles
    require_once 'modeles/bd.class.php';
    require_once 'modeles/message.class.php';
    require_once 'modeles/message.dao.php';
    require_once 'modeles/entreprise.class.php';
    require_once 'modeles/entreprise.dao.php';
    require_once 'modeles/etudiant.class.php';
    require_once 'modeles/etudiant.dao.php';
    require_once 'modeles/annonce.class.php';
    require_once 'modeles/annonce.dao.php';
    require_once 'modeles/logement.class.php';
    require_once 'modeles/logement.dao.php';
    require_once 'modeles/adresse.class.php';
    require_once 'modeles/adresse.dao.php';
    require_once 'modeles/consulter.class.php';
    require_once 'modeles/consulter.dao.php';

    // Les contrôleurs (la classe mère AVANT ses enfants)
    require_once 'controllers/controller.class.php';
    require_once 'controllers/controller_factory.class.php';
    require_once 'controllers/controller_messagerie.class.php';
    require_once 'controllers/controllerAuthentification.php';
    require_once 'controllers/controller_aidesFinancieres.class.php';
    require_once 'controllers/controller_accueil.class.php';
    require_once 'controllers/controller_apropos.class.php';
    require_once 'controllers/controller_annonce.class.php';
