<?php
class ControllerThematique extends Controller{
    public function __construct(\Twig\Environment $twig, \Twig\Loader\FilesystemLoader $loader) {
        parent::__construct($twig, $loader);
    }

    public function afficher(){

        //Génération de la vue
        $template = $this->getTwig()->load('pageThematiques.html.twig');

        echo $template->render(array(
            'titre' => 'Page Thematique',
        ));
    }}

?>
