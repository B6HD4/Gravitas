<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/constantes.php';

use Twig\Environment;
use Twig\Extension\DebugExtension;
use Twig\Extra\Intl\IntlExtension;
use Twig\Loader\FilesystemLoader;

$loader = new FilesystemLoader(__DIR__ . '/../templates');
$twig = new Environment($loader, [
    'debug' => true,
]);

$twig->addExtension(new DebugExtension());

//Ajout de l'extension d'internationalisation qui permet d'utiliser les filtres de date dans twig
$twig->addExtension(new IntlExtension());


$twig->addGlobal('base', BASE_URL);
$twig->addGlobal('src', BASE_URL . '/src');
$twig->addGlobal('css', BASE_URL . '/css');
$twig->addGlobal('logos', BASE_URL . '/logos');
$twig->addGlobal('images', BASE_URL . '/images');
