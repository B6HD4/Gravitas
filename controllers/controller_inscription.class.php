<?php

/**
 * Contrôleur d'inscription : fait le lien entre la vue (Twig) et le modèle (Utilisateur, UtilisateurDao).
 * Les méthodes publiques sont appelées via Controller::call() et retournent le HTML à afficher.
 */
/*
class ControllerInscription extends Controller
{
    
    // Affiche le formulaire d'inscription.
    public function afficher()
    {
        $template = $this->getTwig()->load('pageInscription.html.twig');
        echo $template->render(array(
            'titre' => 'Formulaire Newsletter',

        ));
    }

    // Traite le formulaire d'inscription (POST).
    public function inscrire(): string
    {
        $post = $this->getPost();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $post === null) {
            return $this->afficherFormulaire();
        }

        $pseudo   = trim($this->lireChamp($post, 'pseudo'));
        $email    = strtolower(trim($this->lireChamp($post, 'email')));
        $password = $this->lireChamp($post, 'password'); // pas de trim : les espaces font partie du mot de passe
        $old      = ['pseudo' => $pseudo, 'email' => $email];

        // 1. Validation des champs
        $errors = $this->valider($pseudo, $email, $password);
        if ($errors !== []) {
            return $this->afficherFormulaire($errors, $old, 422);
        }

        // 2. L'utilisateur existe-t-il déjà ?
        $dao = new UtilisateurDao($this->getPdo());
        if ($dao->emailExiste($email)) {
            $errors['email'] = 'Un compte existe déjà avec cet email.';
        }
        if ($dao->pseudoExiste($pseudo)) {
            $errors['pseudo'] = 'Ce pseudo est déjà utilisé.';
        }
        if ($errors !== []) {
            return $this->afficherFormulaire($errors, $old, 409);
        }

        // 3. Construction de l'entité : password_hash() génère un sel aléatoire unique, inclus dans le hash
        $utilisateur = new Utilisateur();
        $utilisateur->setPseudo($pseudo);
        $utilisateur->setEmail($email);
        $utilisateur->setPassword(password_hash($password, PASSWORD_DEFAULT));
        $utilisateur->setDroits('user'); // fixé côté serveur, jamais via le formulaire

        // 4. Ajout en base
        try {
            $dao->ajouter($utilisateur);
        } catch (PDOException $e) {
            // 23000 = contrainte d'unicité (inscription simultanée avec le même email/pseudo)
            if ($e->getCode() === '23000') {
                return $this->afficherFormulaire(['email' => 'Email ou pseudo déjà utilisé.'], $old, 409);
            }
            throw $e;
        }

        return $this->afficherFormulaire([], [], 200, true);
    }

    // ------------------------------------------------------------------

    // @return array<string,string> erreurs indexées par nom de champ
    private function valider(string $pseudo, string $email, string $password): array
    {
        $errors = [];

        $len = mb_strlen($pseudo);
        if ($len < 2 || $len > 50 || !preg_match('~^[\p{L}\p{N}_.-]+$~u', $pseudo)) {
            $errors['pseudo'] = 'Pseudo : 2 à 50 caractères (lettres, chiffres, _ . -).';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
            $errors['email'] = 'Adresse email invalide.';
        }

        if (($error = PasswordValidator::getError($password)) !== null) {
            $errors['password'] = $error;
        }

        return $errors;
    }

    // Retourne la valeur d'un champ POST, ou '' s'il est absent ou n'est pas une chaîne.
    private function lireChamp(array $post, string $nom): string
    {
        return is_string($post[$nom] ?? null) ? $post[$nom] : '';
    }
}
*/
//<?php

class ControllerInscription extends Controller
{
    public function __construct(\Twig\Environment $twig, \Twig\Loader\FilesystemLoader $loader)
    {
        parent::__construct($twig, $loader);
    }

    /** Affiche le formulaire d'inscription. */
    public function afficher()
    {
        // Génération de la vue
        $template = $this->getTwig()->load('pageInscription.html.twig');

        echo $template->render(array(
            'titre' => 'Inscription',
        ));
    }

    /** Traite le formulaire d'inscription (POST). */
    public function inscrire()
    {
        $post = $this->getPost();

        // Formulaire non soumis : on réaffiche simplement la page
        if ($post === null) {
            $this->afficher();
            return;
        }

        $pseudo = trim($post['pseudo'] ?? '');
        $email = strtolower(trim($post['email'] ?? ''));
        $password = $post['password'] ?? ''; // pas de trim : les espaces font partie du mot de passe

        // Validation des champs
        $errors = array();

        $longueur = mb_strlen($pseudo);
        if ($longueur < 2 || $longueur > 50 || !preg_match('~^[\p{L}\p{N}_.-]+$~u', $pseudo)) {
            $errors['pseudo'] = 'Pseudo : 2 à 50 caractères (lettres, chiffres, _ . -).';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
            $errors['email'] = 'Adresse email invalide.';
        }

        $erreurPassword = PasswordValidator::getError($password);
        if ($erreurPassword !== null) {
            $errors['password'] = $erreurPassword;
        }

        // Vérification que l'utilisateur n'existe pas déjà
        $managerUtilisateur = new UtilisateurDao($this->getPdo());
        if (!isset($errors['email']) && $managerUtilisateur->emailExiste($email)) {
            $errors['email'] = 'Un compte existe déjà avec cet email.';
        }
        if (!isset($errors['pseudo']) && $managerUtilisateur->pseudoExiste($pseudo)) {
            $errors['pseudo'] = 'Ce pseudo est déjà utilisé.';
        }

        // En cas d'erreur, on réaffiche le formulaire avec les messages
        if ($errors !== array()) {
            $template = $this->getTwig()->load('pageInscription.html.twig');

            echo $template->render(array(
                'titre' => 'Inscription',
                'errors' => $errors,
                'old' => array('pseudo' => $pseudo, 'email' => $email),
            ));
            return;
        }

        // Création de l'utilisateur (les droits sont fixés côté serveur, jamais via le formulaire)
        $utilisateur = new Utilisateur();
        $utilisateur->setPseudo($pseudo);
        $utilisateur->setEmail($email);
        $utilisateur->setPassword(password_hash($password, PASSWORD_DEFAULT));
        $utilisateur->setDroits('user');

        $managerUtilisateur->ajouter($utilisateur);

        // Affichage du message de succès
        $template = $this->getTwig()->load('pageInscription.html.twig');

        echo $template->render(array(
            'titre' => 'Inscription',
            'succes' => true,
        ));
    }
}