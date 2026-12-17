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
/*
try {
        $controllerName = $_GET['controleur'] ?? '';

        $methode = $_GET['methode'] ?? '';

        // Page d'accueil
        if (($controllerName == '') && ($methode == '')) {
                $controllerName = ' controller_accueil.class.php';
                $methode = 'afficher()';
        }

        if ($controllerName == '') {
                throw new Exception('Le contrôleur n\'est pas défini');
        }

        if ($methode == '') {
                throw new Exception('La méthode n\'est pas définie');
        }

        $controller = ControllerFactory::getController($controllerName, $loader, $twig);

        $controller->call($methode);
} catch (Exception $e) {
        die("Error : {$e->getMessage()}");
}
*/
