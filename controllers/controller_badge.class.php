<?php

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class controllerBadge extends Controller {
        public function __construct(Environment      $twig,
                                    FilesystemLoader $loader) {
                parent::__construct($twig, $loader);
        }

        /**
         * Affiche la page d'accueil avec l'article du jour.
         * URL : index.php (ou index.php?controleur=accueil&methode=afficher)
         */
        public function afficher(): void {
                //Génération de la vue
                $template = $this->getTwig()->load('pageBadges.html.twig');

                echo $template->render(array(
                        'titre' => 'Badges',

                ));
        }
}