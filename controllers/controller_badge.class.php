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
                // Récupération de la catégorie
                $id_badge = $_GET['id_badge'] ?? null;
                $managerBadge = new BadgeDao($this->getPdo());
                $badge = $managerBadge->findAssoc($id_badge);

                //Génération de la vue
                $template = $this->getTwig()->load('pageBadge.html.twig');

                echo $template->render(array(
                        'badge' => $badge,
                ));
        }

        public function lister(): void {
                // Récup des badges
                $managerBadge = new BadgeDao($this->getPdo());
                $badges = $managerBadge->findAll();
                $template = $this->getTwig()->load('pageBadgesAll.html.twig');
                echo $template->render(array(
                        'badges' => $badges,
                ));
        }
}