<?php
/**
 * Base commune à toutes les pages d'administration.
 *
 * Le constructeur :
 *  - exige une connexion (sinon redirection vers la page de connexion) ;
 *  - exige le rôle super administrateur si la page lui est réservée ;
 *  - oblige à changer un mot de passe temporaire avant toute autre action.
 */
abstract class AdminController
{
    protected array $admin;

    public function __construct(bool $reserveSuperAdmin = false)
    {
        $this->admin = Auth::exigerConnexion();

        if ($reserveSuperAdmin) {
            Auth::exigerSuperAdmin();
        }

        if ((int) $this->admin['doit_changer_mdp'] === 1 && page_actuelle() !== 'profil.php') {
            flash('info', 'Pour votre sécurité, choisissez un nouveau mot de passe avant de continuer.');
            rediriger('admin/profil.php');
        }
    }

    /** Affiche une vue de app/views/admin/ dans la mise en page du tableau de bord. */
    protected function afficher(string $vue, string $titre, array $donnees = []): void
    {
        vue('admin/' . $vue, $donnees + [
            'titre' => $titre,
            'admin' => $this->admin,
        ], 'admin');
    }

    /** Valeurs communes : ordre d'affichage (0 à 999) et case "actif". */
    protected function ordreEtActif(): array
    {
        $ordre = champ_entier('ordre') ?? 0;
        return [
            'ordre' => max(0, min(999, $ordre)),
            'actif' => isset($_POST['actif']) ? 1 : 0,
        ];
    }

    /** Erreur MySQL "élément encore utilisé" (clé étrangère RESTRICT). */
    protected function estErreurDeLien(PDOException $e): bool
    {
        return $e->getCode() === '23000';
    }
}
