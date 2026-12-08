<?php
/**
 * Modèle Semestre : requêtes SQL sur la table `semestres`.
 */
class Semestre
{
    /** Semestres actifs d'un niveau, avec leur nombre de matières actives. */
    public static function parNiveau(int $niveauId): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT s.*,
                    (SELECT COUNT(*) FROM matieres m WHERE m.semestre_id = s.id AND m.actif = 1) AS nb_matieres
             FROM semestres s
             WHERE s.niveau_id = ? AND s.actif = 1
             ORDER BY s.ordre, s.nom'
        );
        $stmt->execute([$niveauId]);
        return $stmt->fetchAll();
    }

    /** Tous les semestres avec filière et niveau (administration). */
    public static function tous(?int $filiereId = null): array
    {
        $sql = 'SELECT s.*, n.nom AS niveau_nom, f.id AS filiere_id, f.nom AS filiere_nom,
                       (SELECT COUNT(*) FROM matieres m WHERE m.semestre_id = s.id) AS nb_matieres
                FROM semestres s
                JOIN niveaux n  ON n.id = s.niveau_id
                JOIN filieres f ON f.id = n.filiere_id'
             . ($filiereId ? ' WHERE f.id = ?' : '')
             . ' ORDER BY f.ordre, f.nom, n.ordre, n.nom, s.ordre, s.nom';

        $stmt = Database::connexion()->prepare($sql);
        $stmt->execute($filiereId ? [$filiereId] : []);
        return $stmt->fetchAll();
    }

    /** Un semestre avec son niveau et sa filière. $public = true : toute la chaîne doit être active. */
    public static function trouver(int $id, bool $public = false): ?array
    {
        $sql = 'SELECT s.*, n.nom AS niveau_nom, n.id AS niveau_id, f.id AS filiere_id, f.nom AS filiere_nom
                FROM semestres s
                JOIN niveaux n  ON n.id = s.niveau_id
                JOIN filieres f ON f.id = n.filiere_id
                WHERE s.id = ?' . ($public ? ' AND s.actif = 1 AND n.actif = 1 AND f.actif = 1' : '');
        $stmt = Database::connexion()->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function nomExiste(int $niveauId, string $nom, ?int $saufId = null): bool
    {
        $stmt = Database::connexion()->prepare(
            'SELECT COUNT(*) FROM semestres WHERE niveau_id = ? AND nom = ? AND id <> ?'
        );
        $stmt->execute([$niveauId, $nom, $saufId ?? 0]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public static function creer(array $d): int
    {
        $stmt = Database::connexion()->prepare(
            'INSERT INTO semestres (nom, niveau_id, ordre, actif) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$d['nom'], $d['niveau_id'], $d['ordre'], $d['actif']]);
        return (int) Database::connexion()->lastInsertId();
    }

    public static function modifier(int $id, array $d): void
    {
        $stmt = Database::connexion()->prepare(
            'UPDATE semestres SET nom = ?, niveau_id = ?, ordre = ?, actif = ? WHERE id = ?'
        );
        $stmt->execute([$d['nom'], $d['niveau_id'], $d['ordre'], $d['actif'], $id]);
    }

    public static function nombreMatieres(int $id): int
    {
        $stmt = Database::connexion()->prepare('SELECT COUNT(*) FROM matieres WHERE semestre_id = ?');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn();
    }

    public static function supprimer(int $id): void
    {
        $stmt = Database::connexion()->prepare('DELETE FROM semestres WHERE id = ?');
        $stmt->execute([$id]);
    }
}
