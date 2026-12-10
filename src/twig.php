<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/constantes.php';

define('BASE_URL', '/Gravitas');

$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/../templates');
$twig = new \Twig\Environment($loader);

$twig->addGlobal('base', BASE_URL);
$twig->addGlobal('src', BASE_URL . '/src');
$twig->addGlobal('css', BASE_URL . '/css');
$twig->addGlobal('logos', BASE_URL . '/logos');
$twig->addGlobal('images', BASE_URL . '/images');
