<?php

// require_once __DIR__ . '/config/twig.php';

// echo $twig->render('pageAccueil.html.twig', []);

require_once 'include.php';
/*
require_once __DIR__ . '/src/twig.php';

echo $twig->render('pageAccueil.html.twig', []);
<?php
*/
// Point d'entrée unique : tout passe par ici (routeur)
require_once 'include.php';

try {
    $controllerName = $_GET['controleur'] ?? '';
    $methode        = $_GET['methode'] ?? '';

    // Page d'accueil par défaut
    if ($controllerName === '' && $methode === '') {
        $controllerName = 'accueil';
        $methode        = 'afficher';
    }

    if ($controllerName === '') {
        throw new Exception("Le controleur n'est pas défini");
    }

    if ($methode === '') {
        throw new Exception("La méthode n'est pas définie");
    }

    $controller = ControllerFactory::getController($controllerName, $loader, $twig);
    $controller->call($methode);

} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}

/*
<?php

// Point d'entrée unique : tout passe par ici (routeur)
require_once 'include.php';

try {
    $controllerName = $_GET['controleur'] ?? '';
    $methode        = $_GET['methode'] ?? '';

    // Page d'accueil par défaut
    if ($controllerName === '' && $methode === '') {
        $controllerName = 'accueil';
        $methode        = 'afficher';
    }

    if ($controllerName === '') {
        throw new Exception("Le controleur n'est pas défini");
    }

    if ($methode === '') {
        throw new Exception("La méthode n'est pas définie");
    }

    $controller = ControllerFactory::getController($controllerName, $loader, $twig);
    $controller->call($methode);

} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}
*/
?>
