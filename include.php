<?php

require_once 'vendor/autoload.php';
require_once 'config/constantes.php';
require_once 'config/twig.php';

//Ajout des contrôleurs
require_once 'controllers/controller.class.php';
require_once 'controllers/controller_factory.class.php';
require_once 'controllers/controller_accueil.class.php';
require_once 'controllers/controller_newsletter.class.php';
require_once 'controllers/controller_thematique.class.php';
require_once 'controllers/controller_connexion.class.php';
require_once 'controllers/controller_inscription.class.php';


//Ajout des modèles
require_once 'modeles/bd.class.php';

require_once 'modeles/Badge.class.php';
require_once 'modeles/Badge.dao.php';

require_once 'modeles/Utilisateur.class.php';
require_once 'modeles/Utilisateur.dao.php';

require_once 'modeles/Jeu.class.php';
require_once 'modeles/Jeu.dao.php';

require_once 'modeles/Article.class.php';
require_once 'modeles/Article.dao.php';

require_once 'modeles/Image.class.php';
require_once 'modeles/Image.dao.php';

require_once 'modeles/Thematique.class.php';
require_once 'modeles/Thematique.dao.php';
