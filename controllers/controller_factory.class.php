<?php

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class ControllerFactory
{
    public static function getController($controleur, FilesystemLoader $loader, Environment $twig)
    {
        $controllerName="Controller".ucfirst($controleur);
        if (!class_exists($controllerName)) {
            throw new Exception("Le contrôleur $controllerName n'existe pas");
        }
        return new $controllerName($twig, $loader);

    }
}