<?php
/**
 * Modèle Publication : cours en ligne ET ressources.
 *
 * - Catégorie "cours"                        => table `cours`
 * - Catégories "exercices", "annales", "competences" => table `ressources`
 * - La LECTURE se fait via la sous-requête SOURCE qui réunit les deux tables.
 * - L'ÉCRITURE se fait dans la bonne table selon la catégorie.
 */
class Publication
{
    /**
     * Réunion de `cours` et `ressources` (même contenu que l'ancienne vue `v_publications`).
     * Écrite ici plutôt qu'en vue SQL : certains hébergeurs (ex. InfinityFree)
     * interdisent la création de vues. S'utilise ainsi : FROM ' . Publication::SOURCE . ' v
     */
    public const SOURCE = "(SELECT _utf8mb4'cours' COLLATE utf8mb4_unicode_ci AS source,
               c.id,
               _utf8mb4'cours' COLLATE utf8mb4_unicode_ci AS categorie,
               c.titre, c.description, c.type, c.lien_url, c.fichier_url,
               c.fichier_nom_original, c.fichier_mime, c.fichier_taille, c.stockage,
               c.matiere_id, c.actif, c.publie_par, c.date_creation, c.date_modification
        FROM cours c
        UNION ALL
        SELECT _utf8mb4'ressources' COLLATE utf8mb4_unicode_ci,
               r.id, r.categorie,
               r.titre, r.description, r.type, r.lien_url, r.fichier_url,
               r.fichier_nom_original, r.fichier_mime, r.fichier_taille, r.stockage,
               r.matiere_id, r.actif, r.publie_par, r.date_creation, r.date_modification
        FROM ressources r)";

    /** Table SQL correspondant à une catégorie. */
    public static function table(string $categorie): string
    {
        return $categorie === 'cours' ? 'cours' : 'ressources';
    }

    /** Requête commune : publication + matière + semestre + niveau + filière + auteur. */
    private const SELECT_COMPLET = 'SELECT v.*, m.nom AS matiere_nom, s.id AS semestre_id, s.nom AS semestre_nom,
               n.id AS niveau_id, n.nom AS niveau_nom, f.id AS filiere_id, f.nom AS filiere_nom,
               CONCAT(a.prenom, \' \', a.nom) AS auteur
        FROM ' . self::SOURCE . ' v
        JOIN matieres m  ON m.id = v.matiere_id
        JOIN semestres s ON s.id = m.semestre_id
        JOIN niveaux n   ON n.id = s.niveau_id
        JOIN filieres f  ON f.id = n.filiere_id
        LEFT JOIN administrateurs a ON a.id = v.publie_par';

    /** Condition : la publication ET toute sa chaîne (matière, semestre...) sont actives. */
    private const VISIBLE = 'v.actif = 1 AND m.actif = 1 AND s.actif = 1 AND n.actif = 1 AND f.actif = 1';

    /** Publications visibles d'une matière (espace public), les plus récentes d'abord. */
    public static function parMatiere(int $matiereId): array
    {
        $stmt = Database::connexion()->prepare(
            self::SELECT_COMPLET . ' WHERE v.matiere_id = ? AND ' . self::VISIBLE
            . ' ORDER BY v.date_creation DESC, v.id DESC'
        );
        $stmt->execute([$matiereId]);
        return $stmt->fetchAll();
    }

    /** Une publication. $public = true : elle doit être visible des étudiants. */
    public static function trouver(string $source, int $id, bool $public = false): ?array
    {
        $stmt = Database::connexion()->prepare(
            self::SELECT_COMPLET . ' WHERE v.source = ? AND v.id = ?' . ($public ? ' AND ' . self::VISIBLE : '')
        );
        $stmt->execute([$source, $id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Liste filtrée et paginée.
     * $filtres : categorie, matiere_id, filiere_id, q (texte), public (bool)
     */
    public static function lister(array $filtres, int $page = 1, int $parPage = 20): array
    {
        [$where, $parametres] = self::conditions($filtres);

        $total = Database::connexion()->prepare(
            'SELECT COUNT(*) FROM (' . self::SELECT_COMPLET . $where . ') AS t'
        );
        $total->execute($parametres);
        $nbTotal = (int) $total->fetchColumn();

        $page   = max(1, $page);
        $offset = ($page - 1) * $parPage;
        $stmt = Database::connexion()->prepare(
            self::SELECT_COMPLET . $where
            . ' ORDER BY v.date_creation DESC, v.id DESC LIMIT ' . (int) $parPage . ' OFFSET ' . (int) $offset
        );
        $stmt->execute($parametres);

        return [
            'elements' => $stmt->fetchAll(),
            'total'    => $nbTotal,
            'page'     => $page,
            'pages'    => max(1, (int) ceil($nbTotal / $parPage)),
        ];
    }

    private static function conditions(array $filtres): array
    {
        $conditions = [];
        $parametres = [];

        if (!empty($filtres['public'])) {
            $conditions[] = self::VISIBLE;
        }
        if (!empty($filtres['categorie'])) {
            $conditions[] = 'v.categorie = ?';
            $parametres[] = $filtres['categorie'];
        }
        if (!empty($filtres['matiere_id'])) {
            $conditions[] = 'v.matiere_id = ?';
            $parametres[] = $filtres['matiere_id'];
        }
        if (!empty($filtres['filiere_id'])) {
            $conditions[] = 'f.id = ?';
            $parametres[] = $filtres['filiere_id'];
        }
        if (isset($filtres['q']) && $filtres['q'] !== '') {
            $conditions[] = '(v.titre LIKE ? OR v.description LIKE ? OR m.nom LIKE ?)';
            $motif = like_echapper($filtres['q']);
            array_push($parametres, $motif, $motif, $motif);
        }

        return [$conditions ? ' WHERE ' . implode(' AND ', $conditions) : '', $parametres];
    }

    /** Recherche publique (titre, description, matière). */
    public static function rechercher(string $q, int $limite = 30): array
    {
        return self::lister(['q' => $q, 'public' => true], 1, $limite)['elements'];
    }

    /** Dernières publications (tableau de bord). */
    public static function dernieres(int $nombre = 5): array
    {
        return self::lister([], 1, $nombre)['elements'];
    }

    /** Nombre de publications par catégorie : ['cours' => 3, 'exercices' => 5, ...] */
    public static function compterParCategorie(bool $public = false): array
    {
        $sql = 'SELECT v.categorie, COUNT(*) AS total FROM ' . self::SOURCE . ' v
                JOIN matieres m  ON m.id = v.matiere_id
                JOIN semestres s ON s.id = m.semestre_id
                JOIN niveaux n   ON n.id = s.niveau_id
                JOIN filieres f  ON f.id = n.filiere_id'
             . ($public ? ' WHERE ' . self::VISIBLE : '')
             . ' GROUP BY v.categorie';

        $resultat = array_fill_keys(array_keys(Categorie::toutes()), 0);
        foreach (Database::connexion()->query($sql)->fetchAll() as $ligne) {
            $resultat[$ligne['categorie']] = (int) $ligne['total'];
        }
        return $resultat;
    }

    public static function compter(): int
    {
        return (int) Database::connexion()->query('SELECT COUNT(*) FROM ' . self::SOURCE . ' v')->fetchColumn();
    }

    /** Enregistre une nouvelle publication dans la bonne table. */
    public static function creer(string $categorie, array $d, int $adminId): int
    {
        $colonnes = ['titre', 'description', 'type', 'lien_url', 'fichier_url', 'fichier_nom_original',
                     'fichier_mime', 'fichier_taille', 'stockage', 'matiere_id', 'actif', 'publie_par'];
        $valeurs = [$d['titre'], $d['description'], $d['type'], $d['lien_url'], $d['fichier_url'],
                    $d['fichier_nom_original'], $d['fichier_mime'], $d['fichier_taille'], $d['stockage'],
                    $d['matiere_id'], $d['actif'], $adminId];

        if (self::table($categorie) === 'ressources') {
            $colonnes[] = 'categorie';
            $valeurs[]  = $categorie;
        }

        $sql = 'INSERT INTO ' . self::table($categorie) . ' (' . implode(', ', $colonnes) . ')
                VALUES (' . implode(', ', array_fill(0, count($colonnes), '?')) . ')';
        $stmt = Database::connexion()->prepare($sql);
        $stmt->execute($valeurs);
        return (int) Database::connexion()->lastInsertId();
    }

    public static function modifier(string $categorie, int $id, array $d): void
    {
        $sql = 'UPDATE ' . self::table($categorie) . ' SET titre = ?, description = ?, type = ?, lien_url = ?,
                fichier_url = ?, fichier_nom_original = ?, fichier_mime = ?, fichier_taille = ?, stockage = ?,
                matiere_id = ?, actif = ? WHERE id = ?';
        $stmt = Database::connexion()->prepare($sql);
        $stmt->execute([$d['titre'], $d['description'], $d['type'], $d['lien_url'], $d['fichier_url'],
                        $d['fichier_nom_original'], $d['fichier_mime'], $d['fichier_taille'], $d['stockage'],
                        $d['matiere_id'], $d['actif'], $id]);
    }

    public static function supprimer(string $categorie, int $id): void
    {
        $stmt = Database::connexion()->prepare('DELETE FROM ' . self::table($categorie) . ' WHERE id = ?');
        $stmt->execute([$id]);
    }
}
