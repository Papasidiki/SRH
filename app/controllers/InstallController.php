<?php
/**
 * Création du PREMIER super administrateur (install.php).
 *
 * La page n'existe plus (erreur 404) dès que l'une de ces conditions est vraie :
 *  - INSTALL_ENABLED=false dans .env ;
 *  - le fichier storage/install.lock existe ;
 *  - au moins un administrateur existe déjà en base.
 *
 * Elle exige en plus le jeton secret INSTALL_TOKEN défini dans .env.
 */
class InstallController
{
    private const FICHIER_VERROU = STORAGE_PATH . '/install.lock';

    public function installer(): void
    {
        if (!$this->disponible()) {
            abandonner(404);
        }

        $erreurs = [];
        $saisie  = ['nom' => '', 'prenom' => '', 'email' => ''];

        if (est_post()) {
            csrf_verifier();

            if (!Auth::limiterTentatives('installation')) {
                abandonner(429, 'Trop de tentatives', 'Trop d\'essais. Réessayez dans 15 minutes.');
            }

            $saisie = [
                'nom'    => champ('nom'),
                'prenom' => champ('prenom'),
                'email'  => mb_strtolower(champ('email')),
            ];
            $jeton  = (string) ($_POST['jeton'] ?? '');
            $mdp    = (string) ($_POST['mot_de_passe'] ?? '');
            $mdp2   = (string) ($_POST['confirmation'] ?? '');

            $jetonAttendu = (string) config('app.install.jeton');
            if ($jetonAttendu === '' || str_starts_with($jetonAttendu, 'changez-moi') || !hash_equals($jetonAttendu, $jeton)) {
                Auth::noterEchec('installation');
                $erreurs['jeton'] = 'Jeton d\'installation incorrect (voir INSTALL_TOKEN dans le fichier .env).';
            }
            if ($saisie['nom'] === '' || longueur($saisie['nom']) > 100) {
                $erreurs['nom'] = 'Le nom est obligatoire (100 caractères maximum).';
            }
            if ($saisie['prenom'] === '' || longueur($saisie['prenom']) > 100) {
                $erreurs['prenom'] = 'Le prénom est obligatoire (100 caractères maximum).';
            }
            if (!email_valide($saisie['email'])) {
                $erreurs['email'] = 'Adresse e-mail invalide.';
            }
            if ($erreurMdp = erreur_mot_de_passe($mdp)) {
                $erreurs['mot_de_passe'] = $erreurMdp;
            } elseif ($mdp !== $mdp2) {
                $erreurs['confirmation'] = 'Les deux mots de passe ne correspondent pas.';
            }

            if (!$erreurs) {
                // Nouvelle vérification juste avant la création (deux envois simultanés)
                if (Administrateur::compter() > 0) {
                    abandonner(404);
                }

                $id = Administrateur::creer($saisie + ['mot_de_passe' => $mdp, 'role' => 'super_admin'], null, false);
                file_put_contents(self::FICHIER_VERROU, 'Installation effectuée le ' . date('Y-m-d H:i:s') . PHP_EOL);
                Log::ajouter('installation', 'administrateur', $id, $saisie['prenom'] . ' ' . $saisie['nom'], $id);

                flash('succes', 'Le compte super administrateur a été créé. Vous pouvez maintenant vous connecter. '
                    . 'Pensez à mettre INSTALL_ENABLED=false dans le fichier .env.');
                rediriger('admin/login.php');
            }
        }

        vue('install/formulaire', [
            'titre'   => 'Installation',
            'erreurs' => $erreurs,
            'saisie'  => $saisie,
        ], 'auth');
    }

    private function disponible(): bool
    {
        return config('app.install.active') === true
            && !is_file(self::FICHIER_VERROU)
            && Administrateur::compter() === 0;
    }
}
