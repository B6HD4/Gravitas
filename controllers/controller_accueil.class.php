<?php

class ControllerAccueil extends Controller
{
    public function __construct(\Twig\Environment $twig, \Twig\Loader\FilesystemLoader $loader)
    {
        parent::__construct($twig, $loader);
    }

    /**
     * Affiche la page d'accueil avec l'article du jour.
     * URL : index.php  (ou index.php?controleur=accueil&methode=afficher)
     */
    public function afficher(): void
    {
        $managerArticle = new ArticleDao($this->getPdo());
        $articleDuJour  = $managerArticle->findArticleDuJour();

        echo $this->getTwig()->render('pageAccueil.html.twig', [
            'menu'          => 'accueil',
            'articleDuJour' => $articleDuJour,
        ]);
    }
}