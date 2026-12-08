<?php
/**
 * "Mon profil" : informations du compte et changement de mot de passe.
 */
class ProfilController extends AdminController
{
    public function gerer(): void
    {
        $erreurs = [];

        if (est_post()) {
            csrf_verifier();

            $actuel  = (string) ($_POST['actuel'] ?? '');
            $nouveau = (string) ($_POST['nouveau'] ?? '');
            $confirmation = (string) ($_POST['confirmation'] ?? '');

            if (!password_verify($actuel, $this->admin['mot_de_passe'])) {
                $erreurs['actuel'] = 'Le mot de passe actuel est incorrect.';
            }
            if ($erreur = erreur_mot_de_passe($nouveau)) {
                $erreurs['nouveau'] = $erreur;
            } elseif ($nouveau === $actuel) {
                $erreurs['nouveau'] = 'Le nouveau mot de passe doit être différent de l\'actuel.';
            } elseif ($nouveau !== $confirmation) {
                $erreurs['confirmation'] = 'Les deux mots de passe ne correspondent pas.';
            }

            if (!$erreurs) {
                Administrateur::changerMotDePasse((int) $this->admin['id'], $nouveau, false);
                session_regenerate_id(true);
                Log::ajouter('changement_mdp');
                flash('succes', 'Votre mot de passe a été modifié.');
                rediriger('admin/dashboard.php');
            }
        }

        $this->afficher('profil', 'Mon profil', [
            'erreurs'     => $erreurs,
            'obligatoire' => (int) $this->admin['doit_changer_mdp'] === 1,
        ]);
    }
}
