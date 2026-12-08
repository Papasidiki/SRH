<?php
/**
 * Pages de l'espace étudiant (aucun compte nécessaire).
 * Parcours : Accueil → Filière → Niveau → Semestre → Matière (ressources).
 */
class PublicController
{
    public function accueil(): void
    {
        vue('public/accueil', [
            'navActive'  => 'accueil',
            'filieres'   => Filiere::toutes(),
            'categories' => Categorie::toutes(),
            'compteurs'  => Publication::compterParCategorie(true),
        ]);
    }

    /** Page 2 : niveaux d'une filière. */
    public function filiere(): void
    {
        $id = param_id();
        $filiere = $id ? Filiere::trouver($id, true) : null;
        if (!$filiere) {
            abandonner(404, 'Filière introuvable', 'Cette filière n\'existe pas ou n\'est plus disponible.');
        }

        vue('public/filiere', [
            'titre'   => $filiere['nom'],
            'filiere' => $filiere,
            'niveaux' => Niveau::parFiliere($id),
        ]);
    }

    /** Page 3 : semestres d'un niveau. */
    public function niveau(): void
    {
        $id = param_id();
        $niveau = $id ? Niveau::trouver($id, true) : null;
        if (!$niveau) {
            abandonner(404, 'Niveau introuvable', 'Ce niveau n\'existe pas ou n\'est plus disponible.');
        }

        vue('public/niveau', [
            'titre'     => $niveau['nom'] . ' · ' . $niveau['filiere_nom'],
            'niveau'    => $niveau,
            'semestres' => Semestre::parNiveau($id),
        ]);
    }

    /** Page 4 : matières d'un semestre. */
    public function semestre(): void
    {
        $id = param_id();
        $semestre = $id ? Semestre::trouver($id, true) : null;
        if (!$semestre) {
            abandonner(404, 'Semestre introuvable', 'Ce semestre n\'existe pas ou n\'est plus disponible.');
        }

        vue('public/semestre', [
            'titre'    => $semestre['nom'] . ' · ' . $semestre['niveau_nom'] . ' · ' . $semestre['filiere_nom'],
            'semestre' => $semestre,
            'matieres' => Matiere::parSemestre($id),
        ]);
    }

    /** Page 5 : ressources d'une matière, regroupées par catégorie. */
    public function matiere(): void
    {
        $id = param_id();
        $matiere = $id ? Matiere::trouver($id, true) : null;
        if (!$matiere) {
            abandonner(404, 'Matière introuvable', 'Cette matière n\'existe pas ou n\'est plus disponible.');
        }

        $categories   = Categorie::toutes();
        $publications = Publication::parMatiere($id);

        $parCategorie = array_fill_keys(array_keys($categories), []);
        foreach ($publications as $publication) {
            $parCategorie[$publication['categorie']][] = $publication;
        }

        $filtre = param_texte('categorie');
        if (!isset($categories[$filtre])) {
            $filtre = 'toutes';
        }

        vue('public/matiere', [
            'titre'        => $matiere['nom'],
            'matiere'      => $matiere,
            'categories'   => $categories,
            'parCategorie' => $parCategorie,
            'total'        => count($publications),
            'filtre'       => $filtre,
        ]);
    }

    /** Toutes les ressources publiées, filtrables par catégorie et filière. */
    public function ressources(): void
    {
        $categories = Categorie::toutes();
        $categorie  = param_texte('categorie');
        if (!isset($categories[$categorie])) {
            $categorie = '';
        }
        $filiereId = param_id('filiere');
        $page      = param_id('page') ?? 1;

        $resultat = Publication::lister([
            'public'     => true,
            'categorie'  => $categorie,
            'filiere_id' => $filiereId,
        ], $page, 12);

        vue('public/ressources', [
            'titre'      => 'Ressources',
            'navActive'  => 'ressources',
            'categories' => $categories,
            'filieres'   => Filiere::toutes(),
            'categorie'  => $categorie,
            'filiereId'  => $filiereId,
            'resultat'   => $resultat,
        ]);
    }

    public function aPropos(): void
    {
        vue('public/a-propos', [
            'titre'      => 'À propos',
            'navActive'  => 'apropos',
            'categories' => Categorie::toutes(),
        ]);
    }
}
