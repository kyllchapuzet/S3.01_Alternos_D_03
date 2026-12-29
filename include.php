<?php
    session_start();

    //Ajout de l'autoload de composer
    require_once __DIR__ . '/vendor/autoload.php';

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
    require_once __DIR__ . '/config/twig.php';

    $twig->addGlobal('session', $_SESSION);

    // Les modèles
    require_once __DIR__ . '/modeles/bd.class.php';
    require_once __DIR__ . '/modeles/message.class.php';
    require_once __DIR__ . '/modeles/message.dao.php';
    require_once __DIR__ . '/modeles/entreprise.class.php';
    require_once __DIR__ . '/modeles/entreprise.dao.php';
    require_once __DIR__ . '/modeles/etudiant.class.php';
    require_once __DIR__ . '/modeles/etudiant.dao.php';
    require_once __DIR__ . '/modeles/annonce.class.php';
    require_once __DIR__ . '/modeles/annonce.dao.php';
    require_once __DIR__ . '/modeles/logement.class.php';
    require_once __DIR__ . '/modeles/logement.dao.php';
    require_once __DIR__ . '/modeles/adresse.class.php';
    require_once __DIR__ . '/modeles/adresse.dao.php';
    require_once __DIR__ . '/modeles/consulter.class.php';
    require_once __DIR__ . '/modeles/consulter.dao.php';
    require_once __DIR__ . '/modeles/compteUtilisateur.class.php';
    require_once __DIR__ . '/modeles/compteUtilisateur.dao.php';

    // Les contrôleurs (la classe mère AVANT ses enfants)
    require_once __DIR__ . '/controllers/controller.class.php';
    require_once __DIR__ . '/controllers/controller_factory.class.php';
    require_once __DIR__ . '/controllers/controller_messagerie.class.php';
    require_once __DIR__ . '/controllers/controller_affichagePageSimple.class.php';
    require_once __DIR__ . '/controllers/controller_annonce.class.php';
    require_once __DIR__ . '/controllers/controllerCompteUtilisateur.class.php';
    require_once __DIR__ . '/controllers/controller_logement.class.php';
