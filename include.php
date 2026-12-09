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
    require_once 'modeles/message_dao.class.php';
    require_once 'modeles/entreprise.class.php';
    require_once 'modeles/entreprise_dao.class.php';
    require_once 'modeles/etudiant.class.php';
    require_once 'modeles/etudiant_dao.class.php';
    require_once 'modeles/logement.class.php';
    require_once 'modeles/logement.dao.php';

    // Les contrôleurs (la classe mère AVANT ses enfants)
    require_once 'controllers/controller.class.php';
    require_once 'controllers/controller_factory.class.php';
    require_once 'controllers/controller_messagerie.class.php';