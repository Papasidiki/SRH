<?php
/**
 * Modèle Matiere : requêtes SQL sur la table `matieres`.
 */
class Matiere
{
    /** Matières actives d'un semestre, avec leur nombre de ressources publiées. */
    public static function parSemestre(int $semestreId): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT m.*,
                    (SELECT COUNT(*) FROM cours c WHERE c.matiere_id = m.id AND c.actif = 1)
                    + (SELECT COUNT(*) FROM ressources r WHERE r.matiere_id = m.id AND r.actif = 1) AS nb_ressources
             FROM matieres m
             WHERE m.semestre_id = ? AND m.actif = 1
             ORDER BY m.ordre, m.nom'
        );
        $stmt->execute([$semestreId]);
        return $stmt->fetchAll();
    }

    /** Toutes les matières avec leur chemin complet (administration), filtrables. */
    public static function toutes(?int $filiereId = null, ?int $semestreId = null): array
    {
        $conditions = [];
        $parametres = [];
        if ($filiereId) {
            $conditions[] = 'f.id = ?';
            $parametres[] = $filiereId;
        }
        if ($semestreId) {
            $conditions[] = 's.id = ?';
            $parametres[] = $semestreId;
        }

        $sql = 'SELECT m.*, s.nom AS semestre_nom, n.id AS niveau_id, n.nom AS niveau_nom,
                       f.id AS filiere_id, f.nom AS filiere_nom,
                       (SELECT COUNT(*) FROM cours c WHERE c.matiere_id = m.id)
                       + (SELECT COUNT(*) FROM ressources r WHERE r.matiere_id = m.id) AS nb_ressources
                FROM matieres m
                JOIN semestres s ON s.id = m.semestre_id
                JOIN niveaux n   ON n.id = s.niveau_id
                JOIN filieres f  ON f.id = n.filiere_id'
             . ($conditions ? ' WHERE ' . implode(' AND ', $conditions) : '')
             . ' ORDER BY f.ordre, f.nom, n.ordre, n.nom, s.ordre, s.nom, m.ordre, m.nom';

        $stmt = Database::connexion()->prepare($sql);
        $stmt->execute($parametres);
        return $stmt->fetchAll();
    }

    /** Une matière avec semestre, niveau et filière. $public = true : toute la chaîne doit être active. */
    public static function trouver(int $id, bool $public = false): ?array
    {
        $sql = 'SELECT m.*, s.nom AS semestre_nom, n.id AS niveau_id, n.nom AS niveau_nom,
                       f.id AS filiere_id, f.nom AS filiere_nom
                FROM matieres m
                JOIN semestres s ON s.id = m.semestre_id
                JOIN niveaux n   ON n.id = s.niveau_id
                JOIN filieres f  ON f.id = n.filiere_id
                WHERE m.id = ?'
             . ($public ? ' AND m.actif = 1 AND s.actif = 1 AND n.actif = 1 AND f.actif = 1' : '');
        $stmt = Database::connexion()->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function nomExiste(int $semestreId, string $nom, ?int $saufId = null): bool
    {
        $stmt = Database::connexion()->prepare(
            'SELECT COUNT(*) FROM matieres WHERE semestre_id = ? AND nom = ? AND id <> ?'
        );
        $stmt->execute([$semestreId, $nom, $saufId ?? 0]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public static function creer(array $d, int $adminId): int
    {
        $stmt = Database::connexion()->prepare(
            'INSERT INTO matieres (nom, description, semestre_id, ordre, actif, cree_par) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$d['nom'], $d['description'], $d['semestre_id'], $d['ordre'], $d['actif'], $adminId]);
        return (int) Database::connexion()->lastInsertId();
    }

    public static function modifier(int $id, array $d): void
    {
        $stmt = Database::connexion()->prepare(
            'UPDATE matieres SET nom = ?, description = ?, semestre_id = ?, ordre = ?, actif = ? WHERE id = ?'
        );
        $stmt->execute([$d['nom'], $d['description'], $d['semestre_id'], $d['ordre'], $d['actif'], $id]);
    }

    public static function nombrePublications(int $id): int
    {
        $stmt = Database::connexion()->prepare(
            'SELECT (SELECT COUNT(*) FROM cours WHERE matiere_id = ?) + (SELECT COUNT(*) FROM ressources WHERE matiere_id = ?)'
        );
        $stmt->execute([$id, $id]);
        return (int) $stmt->fetchColumn();
    }

    public static function supprimer(int $id): void
    {
        $stmt = Database::connexion()->prepare('DELETE FROM matieres WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function compter(bool $activesSeulement = false): int
    {
        $sql = 'SELECT COUNT(*) FROM matieres' . ($activesSeulement ? ' WHERE actif = 1' : '');
        return (int) Database::connexion()->query($sql)->fetchColumn();
    }

    /** Recherche de matières par nom ou description (espace public). */
    public static function rechercher(string $q, int $limite = 20): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT m.id, m.nom, m.description, s.nom AS semestre_nom, n.nom AS niveau_nom, f.nom AS filiere_nom
             FROM matieres m
             JOIN semestres s ON s.id = m.semestre_id
             JOIN niveaux n   ON n.id = s.niveau_id
             JOIN filieres f  ON f.id = n.filiere_id
             WHERE m.actif = 1 AND s.actif = 1 AND n.actif = 1 AND f.actif = 1
               AND (m.nom LIKE ? OR m.description LIKE ?)
             ORDER BY (m.nom LIKE ?) DESC, m.nom
             LIMIT ' . (int) $limite
        );
        $motif = like_echapper($q);
        $stmt->execute([$motif, $motif, $motif]);
        return $stmt->fetchAll();
    }
}
