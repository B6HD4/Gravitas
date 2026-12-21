<?php

/**
 * Contrôleur de connexion : authentifie un utilisateur (pseudo ou email + mot de passe) et gère la session.
 * Les méthodes publiques sont appelées via Controller::call().
 */
/*
class ControllerConnexion extends Controller
{
    public function __construct(\Twig\Environment $twig, \Twig\Loader\FilesystemLoader $loader)
    {
        parent::__construct($twig, $loader);
    }
    // Affiche le formulaire de connexion.
    public function afficher()
    {
        if (isset($_SESSION['utilisateur'])) {
            $this->rediriger(self::ACCUEIL);
        }
        $template = $this->getTwig()->load('pageConnexion.html.twig');
        echo $template->render(array(
            'titre' => 'Connexion',

        ));
    }

    // Traite le formulaire de connexion (POST).
    public function connecter()
    {
        $post = $this->getPost();

        if ($post === null) {
            $this->afficher();
            return;
        }
        

        $identifiant = trim($this->lireChamp($post, 'identifiant'));
        $password    = $this->lireChamp($post, 'password');

        // 1. Champs obligatoires
        $errors = [];
        if ($identifiant === '') {
            $errors['identifiant'] = "L'identifiant est obligatoire.";
        }
        if ($password === '') {
            $errors['password'] = 'Le mot de passe est obligatoire.';
        }
        if ($errors !== []) {
            return $this->afficherFormulaire($errors, $identifiant, null, 422);
        }

        // 2. L'identifiant existe-t-il ?
        $dao = new UtilisateurDao($this->getPdo());
        $utilisateur = $dao->trouverParIdentifiant($identifiant);
        if ($utilisateur === null) {
            return $this->afficherFormulaire(
                ['identifiant' => "Cet identifiant n'existe pas."],
                $identifiant,
                self::WARNING,
                401
            );
        }

        // 3. Le mot de passe est-il bon ?
        $hash = $utilisateur->getPassword() ?? '';
        if (!password_verify($password, $hash)) {
            return $this->afficherFormulaire([], $identifiant, self::WARNING, 401);
        }

        // 4. Si l'algorithme de hachage a évolué, on re-hache le mot de passe
        if (password_needs_rehash($hash, PASSWORD_DEFAULT)) {
            $dao->mettreAJourPassword($utilisateur->getId(), password_hash($password, PASSWORD_DEFAULT));
        }

        // 5. Ouverture de la session (nouvel identifiant de session contre la fixation de session)
        session_regenerate_id(true);
        $_SESSION['utilisateur'] = [
            'id'     => $utilisateur->getId(),
            'pseudo' => $utilisateur->getPseudo(),
            'droits' => $utilisateur->getDroits(),
        ];

        $this->rediriger(self::ACCUEIL);
    }

    // Ferme la session.
    public function deconnecter(): never
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        $this->rediriger('controleur.php?controleur=connexion&methode=afficher');
    }

    // ------------------------------------------------------------------

    private function rediriger(string $url): never
    {
        header('Location: ' . $url);
        exit;
    }

    // Retourne la valeur d'un champ POST, ou '' s'il est absent ou n'est pas une chaîne.
    private function lireChamp(array $post, string $nom): string
    {
        return is_string($post[$nom] ?? null) ? $post[$nom] : '';
    }
}
*/

//<?php

class ControllerConnexion extends Controller
{
    public function __construct(\Twig\Environment $twig, \Twig\Loader\FilesystemLoader $loader)
    {
        parent::__construct($twig, $loader);
    }

    /** Affiche le formulaire de connexion. */
    public function afficher()
    {
        // Génération de la vue
        $template = $this->getTwig()->load('pageConnexion.html.twig');

        echo $template->render(array(
            'titre' => 'Connexion',
        ));
    }

    /** Traite le formulaire de connexion (POST). */
    public function connecter()
    {
        $post = $this->getPost();

        // Formulaire non soumis : on réaffiche simplement la page
        if ($post === null) {
            $this->afficher();
            return;
        }

        $identifiant = trim($post['identifiant'] ?? '');
        $password = $post['password'] ?? '';

        // Vérification des champs obligatoires
        $errors = array();
        if ($identifiant === '') {
            $errors['identifiant'] = "L'identifiant est obligatoire.";
        }
        if ($password === '') {
            $errors['password'] = 'Le mot de passe est obligatoire.';
        }

        // Recherche de l'utilisateur et vérification du mot de passe
        $utilisateur = null;
        if ($errors === array()) {
            $managerUtilisateur = new UtilisateurDao($this->getPdo());
            $utilisateur = $managerUtilisateur->trouverParIdentifiant($identifiant);

            if ($utilisateur === null || !password_verify($password, $utilisateur->getPassword())) {
                $errors['connexion'] = 'Identifiant ou mot de passe incorrect.';
            }
        }

        // En cas d'erreur, on réaffiche le formulaire avec les messages
        if ($errors !== array()) {
            $template = $this->getTwig()->load('pageConnexion.html.twig');

            echo $template->render(array(
                'titre' => 'Connexion',
                'errors' => $errors,
                'identifiant' => $identifiant,
            ));
            return;
        }

        // Ouverture de la session
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_regenerate_id(true);
        $_SESSION['utilisateur'] = array(
            'id' => $utilisateur->getId(),
            'pseudo' => $utilisateur->getPseudo(),
            'droits' => $utilisateur->getDroits(),
        );

        // Redirection vers la page d'accueil
        header('Location: index.php');
        exit;
    }

    /** Ferme la session. */
    public function deconnecter()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = array();
        session_destroy();

        header('Location: index.php?controleur=connexion&methode=afficher');
        exit;
    }
}