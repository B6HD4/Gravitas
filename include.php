<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/constantes.php';

// Contrôleurs (la classe mère en premier)
require_once __DIR__ . '/controllers/controller.class.php';
require_once __DIR__ . '/controllers/controller_factory.class.php';
require_once __DIR__ . '/controllers/controller_accueil.class.php';

// Modèles
require_once __DIR__ . '/modeles/bd.class.php';

require_once __DIR__ . '/modeles/Badge.class.php';
require_once __DIR__ . '/modeles/Badge.dao.php';

require_once __DIR__ . '/modeles/Utilisateur.class.php';
require_once __DIR__ . '/modeles/Utilisateur.dao.php';

require_once __DIR__ . '/modeles/Jeu.class.php';
require_once __DIR__ . '/modeles/Jeu.dao.php';

require_once __DIR__ . '/modeles/Article.class.php';
require_once __DIR__ . '/modeles/Article.dao.php';

require_once __DIR__ . '/modeles/Image.class.php';
require_once __DIR__ . '/modeles/Image.dao.php';

require_once __DIR__ . '/modeles/Thematique.class.php';
require_once __DIR__ . '/modeles/Thematique.dao.php';

// Twig
$loader = new Twig\Loader\FilesystemLoader(__DIR__ . '/templates');
$twig = new Twig\Environment($loader, [
    'debug' => true, // à enlever en production
]);
$twig->addExtension(new Twig\Extension\DebugExtension());

// URL de base calculée automatiquement : marche en local (/Gravitas)
// comme sur le serveur (/~vcanon/gravitas/Gravitas)
$baseUrl = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');

$twig->addGlobal('base', $baseUrl);
$twig->addGlobal('src', $baseUrl . '/src');
$twig->addGlobal('css', $baseUrl . '/css');
$twig->addGlobal('logos', $baseUrl . '/logos');
$twig->addGlobal('images', $baseUrl . '/images');
