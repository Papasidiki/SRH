<?php
/**
 * Page d'accueil du tableau de bord : statistiques, dernières publications,
 * activités récentes et actions rapides.
 */
class DashboardController extends AdminController
{
    public function index(): void
    {
        $this->afficher('dashboard', 'Vue d\'ensemble', [
            'stats' => [
                'filieres'        => Filiere::compter(),
                'niveaux'         => Niveau::compter(),
                'matieres'        => Matiere::compter(),
                'ressources'      => Publication::compter(),
                'administrateurs' => Administrateur::compter(true),
            ],
            'parCategorie' => Publication::compterParCategorie(),
            'categories'   => Categorie::toutes(),
            'dernieres'    => Publication::dernieres(6),
            'activites'    => Log::recents(8),
        ]);
    }
}
