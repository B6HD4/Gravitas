<?php

/**
 * Contrôleur de connexion : authentifie un utilisateur (pseudo ou email + mot de passe) et gère la session.
 * Les méthodes publiques sont appelées via Controller::call().
 */
class ControllerConnexion extends Controller
{
    private const TEMPLATE = 'connexion.html.twig';
    private const ACCUEIL  = 'controleur.php'; // page affichée après connexion (à adapter)
    private const WARNING  = 'Identifiant ou mot de passe incorrect.';

    /** Affiche le formulaire de connexion. */
    public function afficher(): string
    {
        if (isset($_SESSION['utilisateur'])) {
            $this->rediriger(self::ACCUEIL);
        }
        return $this->afficherFormulaire();
    }

    /** Traite le formulaire de connexion (POST). */
    public function connecter(): string
    {
        $post = $this->getPost();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $post === null) {
            return $this->afficherFormulaire();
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

    /** Ferme la session. */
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

    private function afficherFormulaire(array $errors = [], string $identifiant = '', ?string $warning = null, int $status = 200): string
    {
        http_response_code($status);
        return $this->getTwig()->render(self::TEMPLATE, [
            'errors'      => $errors,
            'identifiant' => $identifiant,
            'warning'     => $warning,
        ]);
    }

    private function rediriger(string $url): never
    {
        header('Location: ' . $url);
        exit;
    }

    /** Retourne la valeur d'un champ POST, ou '' s'il est absent ou n'est pas une chaîne. */
    private function lireChamp(array $post, string $nom): string
    {
        return is_string($post[$nom] ?? null) ? $post[$nom] : '';
    }
}