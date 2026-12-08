<?php
/**
 * Gestion des comptes administrateurs (SUPER ADMINISTRATEUR UNIQUEMENT).
 *
 * Règles de sécurité :
 *  - seul un super administrateur peut accéder à cette page ;
 *  - on ne peut pas désactiver son propre compte ni modifier son propre rôle ;
 *  - il reste toujours au moins un super administrateur actif ;
 *  - les comptes ne sont jamais supprimés, seulement désactivés ;
 *  - un mot de passe temporaire doit être changé à la première connexion.
 */
class AdministrateurAdminController extends AdminController
{
    public function __construct()
    {
        parent::__construct(true);
    }

    public function gerer(): void
    {
        $erreurs = [];
        $edition = null;

        if (est_post()) {
            csrf_verifier();
            $id = champ_entier('id');

            match (champ('action')) {
                'basculer'      => $this->basculer((int) $id),
                'reinitialiser' => $this->reinitialiser((int) $id),
                default         => null,
            };

            [$donnees, $erreurs] = $this->valider($id);
            if (!$erreurs) {
                $this->enregistrer($id, $donnees);
            }
            $edition = $donnees + ['id' => $id];
        } elseif ($id = param_id('modifier')) {
            $edition = Administrateur::trouver($id) ?? abandonner(404);
        } elseif (isset($_GET['nouveau'])) {
            $edition = ['role' => 'admin'];
        }

        $this->afficher('administrateurs', 'Gestion des administrateurs', [
            'administrateurs' => Administrateur::tous(),
            'edition'         => $edition,
            'erreurs'         => $erreurs,
        ]);
    }

    private function valider(?int $id): array
    {
        $d = [
            'nom'    => champ('nom'),
            'prenom' => champ('prenom'),
            'email'  => mb_strtolower(champ('email')),
            'role'   => champ('role') === 'super_admin' ? 'super_admin' : 'admin',
        ];
        $erreurs = [];
        $existant = $id ? (Administrateur::trouver($id) ?? abandonner(404)) : null;

        if ($d['nom'] === '' || longueur($d['nom']) > 100) {
            $erreurs['nom'] = 'Le nom est obligatoire (100 caractères maximum).';
        }
        if ($d['prenom'] === '' || longueur($d['prenom']) > 100) {
            $erreurs['prenom'] = 'Le prénom est obligatoire (100 caractères maximum).';
        }
        if (!email_valide($d['email'])) {
            $erreurs['email'] = 'Adresse e-mail invalide.';
        } elseif (Administrateur::emailExiste($d['email'], $id)) {
            $erreurs['email'] = 'Un compte utilise déjà cette adresse e-mail.';
        }

        if ($existant && $existant['role'] !== $d['role']) {
            if ((int) $existant['id'] === (int) $this->admin['id']) {
                $erreurs['role'] = 'Vous ne pouvez pas modifier votre propre rôle.';
            } elseif ($existant['role'] === 'super_admin' && (int) $existant['actif'] === 1
                && Administrateur::compterSuperAdminsActifs() <= 1) {
                $erreurs['role'] = 'Il doit rester au moins un super administrateur actif.';
            }
        }

        return [$d, $erreurs];
    }

    private function enregistrer(?int $id, array $d): never
    {
        $nomComplet = $d['prenom'] . ' ' . $d['nom'];

        if ($id) {
            Administrateur::modifier($id, $d);
            Log::ajouter('modification', 'administrateur', $id, $nomComplet);
            flash('succes', 'Le compte de ' . $nomComplet . ' a été modifié.');
        } else {
            $mdp = generer_mot_de_passe();
            $id = Administrateur::creer($d + ['mot_de_passe' => $mdp], (int) $this->admin['id'], true);
            Log::ajouter('creation', 'administrateur', $id, $nomComplet);
            $this->afficherMotDePasse($nomComplet, $d['email'], $mdp, 'Le compte a été créé.');
        }
        rediriger('admin/administrateurs.php');
    }

    private function basculer(int $id): never
    {
        $cible = Administrateur::trouver($id) ?? abandonner(404);
        $nomComplet = $cible['prenom'] . ' ' . $cible['nom'];
        $activer = (int) $cible['actif'] !== 1;

        if ($id === (int) $this->admin['id']) {
            flash('erreur', 'Vous ne pouvez pas désactiver votre propre compte.');
        } elseif (!$activer && $cible['role'] === 'super_admin' && Administrateur::compterSuperAdminsActifs() <= 1) {
            flash('erreur', 'Impossible : il doit rester au moins un super administrateur actif.');
        } else {
            Administrateur::definirActif($id, $activer);
            Log::ajouter($activer ? 'activation' : 'desactivation', 'administrateur', $id, $nomComplet);
            flash('succes', 'Le compte de ' . $nomComplet . ' a été ' . ($activer ? 'réactivé.' : 'désactivé. Il ne peut plus se connecter.'));
        }
        rediriger('admin/administrateurs.php');
    }

    private function reinitialiser(int $id): never
    {
        $cible = Administrateur::trouver($id) ?? abandonner(404);
        $nomComplet = $cible['prenom'] . ' ' . $cible['nom'];

        if ($id === (int) $this->admin['id']) {
            flash('erreur', 'Pour votre propre compte, utilisez la page « Mon profil ».');
            rediriger('admin/administrateurs.php');
        }

        $mdp = generer_mot_de_passe();
        Administrateur::changerMotDePasse($id, $mdp, true);
        Log::ajouter('reinitialisation_mdp', 'administrateur', $id, $nomComplet);
        $this->afficherMotDePasse($nomComplet, $cible['email'], $mdp, 'Le mot de passe a été réinitialisé.');
        rediriger('admin/administrateurs.php');
    }

    /** Le mot de passe temporaire n'est affiché qu'une seule fois. */
    private function afficherMotDePasse(string $nom, string $email, string $mdp, string $intro): void
    {
        $_SESSION['_mdp_temporaire'] = [
            'intro' => $intro,
            'nom'   => $nom,
            'email' => $email,
            'mdp'   => $mdp,
        ];
    }
}
