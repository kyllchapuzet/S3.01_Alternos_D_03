<?php

// 1) Composer 
require_once 'vendor/autoload.php';

// 2) Chargement de la configuration -> remplit $GLOBALS['config']
$GLOBALS['config'] = \Symfony\Component\Yaml\Yaml::parseFile('config/config.yml');

// 3) Initialisation de Twig 
require_once 'config/twig.php';

// 4) Les modèles
require_once 'modele/bd.class.php';
require_once 'modele/message.class.php';
require_once 'modele/message_dao.class.php';
require_once 'modele/entreprise.class.php';
require_once 'modele/entreprise_dao.class.php';
require_once 'modele/etudiant.class.php';
require_once 'modele/etudiant_dao.class.php';

// 5) Les contrôleurs
require_once 'controllers/controller.class.php';
require_once 'controllers/controller_factory.class.php';
require_once 'controllers/controller_messagerie.class.php';