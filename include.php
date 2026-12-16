<?php
require_once 'vendor/autoload.php';
require_once 'config/constantes.php';
require_once 'config/twig.php';
require_once 'modeles/bd.class.php';

//Ajout des contrôleurs

require_once 'controllers/controller_factory.class.php';
require_once 'controllers/controller_accueil.class.php';

//Ajout des modèles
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
//<?php

// Code commun à toutes les pages : remplace l'ancien controleur.php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/constantes.php'; // DB_HOST, DB_NAME, DB_USER, DB_PASS, WEBSITE_*...

use Twig\Extra\Intl\IntlExtension;

/**
 * Autoload des classes maison.
 * Convertit un nom de classe CamelCase en snake_case :
 *   ArticleDao        -> article_dao.class.php   (dans dao/)
 *   ControllerAccueil -> controller_accueil.class.php (dans controleurs/)
 * Attention : sous Linux les noms de fichiers sont sensibles à la casse,
 * donc tous les fichiers de classes doivent être en minuscules.
 */
spl_autoload_register(function (string $classe): void {
    $fichier = strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $classe)) . '.class.php';

    foreach (['modeles', 'dao', 'controleurs', '.'] as $dossier) {
        $chemin = __DIR__ . '/' . $dossier . '/' . $fichier;
        if (is_file($chemin)) {
            require_once $chemin;
            return;
        }
    }
});

// Initialisation de Twig
$loader = new Twig\Loader\FilesystemLoader(__DIR__ . '/../templates');

$twig = new Twig\Environment($loader, [
    'debug' => true, // à enlever en production
]);

$twig->getExtension(\Twig\Extension\CoreExtension::class)->setTimezone('Europe/Paris');
$twig->addExtension(new \Twig\Extension\DebugExtension());
$twig->addExtension(new IntlExtension());

// Variables utilisées par base.html.twig ({{ base }}, {{ logos }}, {{ src }})
// À adapter à ton arborescence réelle
$twig->addGlobal('base', '..');
$twig->addGlobal('logos', '../assets/logos');
$twig->addGlobal('src', '.');
?>
