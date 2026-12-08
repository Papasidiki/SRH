<?php
/**
 * Modèle Niveau : requêtes SQL sur la table `niveaux` (L1, L2, Master 1...).
 */
class Niveau
{
    /** Niveaux actifs d'une filière, avec leur nombre de semestres actifs. */
    public static function parFiliere(int $filiereId): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT n.*,
                    (SELECT COUNT(*) FROM semestres s WHERE s.niveau_id = n.id AND s.actif = 1) AS nb_semestres
             FROM niveaux n
             WHERE n.filiere_id = ? AND n.actif = 1
             ORDER BY n.ordre, n.nom'
        );
        $stmt->execute([$filiereId]);
        return $stmt->fetchAll();
    }

    /** Tous les niveaux avec le nom de leur filière (administration). */
    public static function tous(?int $filiereId = null): array
    {
        $sql = 'SELECT n.*, f.nom AS filiere_nom,
                       (SELECT COUNT(*) FROM semestres s WHERE s.niveau_id = n.id) AS nb_semestres
                FROM niveaux n
                JOIN filieres f ON f.id = n.filiere_id'
             . ($filiereId ? ' WHERE n.filiere_id = ?' : '')
             . ' ORDER BY f.ordre, f.nom, n.ordre, n.nom';

        $stmt = Database::connexion()->prepare($sql);
        $stmt->execute($filiereId ? [$filiereId] : []);
        return $stmt->fetchAll();
    }

    /** Un niveau avec sa filière. $public = true : niveau ET filière doivent être actifs. */
    public static function trouver(int $id, bool $public = false): ?array
    {
        $sql = 'SELECT n.*, f.nom AS filiere_nom
                FROM niveaux n
                JOIN filieres f ON f.id = n.filiere_id
                WHERE n.id = ?' . ($public ? ' AND n.actif = 1 AND f.actif = 1' : '');
        $stmt = Database::connexion()->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function nomExiste(int $filiereId, string $nom, ?int $saufId = null): bool
    {
        $stmt = Database::connexion()->prepare(
            'SELECT COUNT(*) FROM niveaux WHERE filiere_id = ? AND nom = ? AND id <> ?'
        );
        $stmt->execute([$filiereId, $nom, $saufId ?? 0]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public static function creer(array $d): int
    {
        $stmt = Database::connexion()->prepare(
            'INSERT INTO niveaux (nom, filiere_id, ordre, actif) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$d['nom'], $d['filiere_id'], $d['ordre'], $d['actif']]);
        return (int) Database::connexion()->lastInsertId();
    }

    public static function modifier(int $id, array $d): void
    {
        $stmt = Database::connexion()->prepare(
            'UPDATE niveaux SET nom = ?, filiere_id = ?, ordre = ?, actif = ? WHERE id = ?'
        );
        $stmt->execute([$d['nom'], $d['filiere_id'], $d['ordre'], $d['actif'], $id]);
    }

    public static function nombreSemestres(int $id): int
    {
        $stmt = Database::connexion()->prepare('SELECT COUNT(*) FROM semestres WHERE niveau_id = ?');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn();
    }

    public static function supprimer(int $id): void
    {
        $stmt = Database::connexion()->prepare('DELETE FROM niveaux WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function compter(): int
    {
        return (int) Database::connexion()->query('SELECT COUNT(*) FROM niveaux')->fetchColumn();
    }
}
