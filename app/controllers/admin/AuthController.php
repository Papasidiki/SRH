<?php
/**
 * Connexion et déconnexion des administrateurs.
 */
class AuthController
{
    public function connexion(): void
    {
        if (Auth::utilisateur()) {
            rediriger('admin/dashboard.php');
        }

        $erreur = null;
        $email  = '';

        if (est_post()) {
            csrf_verifier();
            $email = champ('email');
            $motDePasse = (string) ($_POST['mot_de_passe'] ?? '');

            if ($email === '' || $motDePasse === '') {
                $erreur = 'Veuillez saisir votre adresse e-mail et votre mot de passe.';
            } else {
                $erreur = Auth::connecter($email, $motDePasse);
                if ($erreur === null) {
                    rediriger('admin/dashboard.php');
                }
            }
        }

        vue('admin/login', [
            'titre'  => 'Connexion administrateur',
            'erreur' => $erreur,
            'email'  => $email,
        ], 'auth');
    }

    /** La déconnexion se fait en POST avec jeton CSRF. */
    public function deconnexion(): void
    {
        if (!est_post()) {
            rediriger('admin/dashboard.php');
        }
        csrf_verifier();
        Auth::deconnecter();
        flash('succes', 'Vous êtes déconnecté(e).');
        rediriger('admin/login.php');
    }
}
