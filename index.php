<?php

require_once __DIR__ . '/include.php';

try {
    $controllerName = $_GET['controleur'] ?? 'accueil';
    $methode        = $_GET['methode'] ?? 'afficher';

    $controller = ControllerFactory::getController($controllerName, $loader, $twig);
    $controller->call($methode);

} catch (Throwable $e) {
    die('Erreur : ' . $e->getMessage());
}
