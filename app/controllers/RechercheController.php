<?php
/**
 * Moteur de recherche : matières, cours, exercices, anciens DS, compétences.
 *  - recherche.php?q=...              => page de résultats
 *  - recherche.php?q=...&format=json  => suggestions instantanées (barre de recherche)
 */
class RechercheController
{
    private const LONGUEUR_MIN = 2;

    public function index(): void
    {
        $q = mb_substr(param_texte('q'), 0, 100);
        $assezLong = mb_strlen($q) >= self::LONGUEUR_MIN;

        $matieres     = $assezLong ? Matiere::rechercher($q, 20) : [];
        $publications = $assezLong ? Publication::rechercher($q, 40) : [];

        if (param_texte('format') === 'json') {
            $this->json($q, array_slice($matieres, 0, 4), array_slice($publications, 0, 6));
        }

        vue('public/recherche', [
            'titre'        => $q !== '' ? 'Recherche : ' . $q : 'Recherche',
            'q'            => $q,
            'assezLong'    => $assezLong,
            'matieres'     => $matieres,
            'publications' => $publications,
            'categories'   => Categorie::toutes(),
        ]);
    }

    private function json(string $q, array $matieres, array $publications): never
    {
        $categories = Categorie::toutes();

        $resultats = [];
        foreach ($matieres as $m) {
            $resultats[] = [
                'titre'     => $m['nom'],
                'sousTitre' => $m['filiere_nom'] . ' · ' . $m['niveau_nom'] . ' · ' . $m['semestre_nom'],
                'categorie' => 'Matière',
                'url'       => url('matiere.php?id=' . $m['id']),
            ];
        }
        foreach ($publications as $p) {
            $resultats[] = [
                'titre'     => $p['titre'],
                'sousTitre' => $p['matiere_nom'],
                'categorie' => $categories[$p['categorie']]['nom'] ?? '',
                'url'       => url('matiere.php?id=' . $p['matiere_id'] . '#publication-' . $p['source'] . '-' . $p['id']),
            ];
        }

        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode([
            'q'         => $q,
            'resultats' => $resultats,
            'toutVoir'  => url('recherche.php?q=' . rawurlencode($q)),
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
        exit;
    }
}
