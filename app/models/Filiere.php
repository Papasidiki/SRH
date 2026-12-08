<?php
/**
 * Modèle Filiere : requêtes SQL sur la table `filieres`.
 */
class Filiere
{
    /** Toutes les filières (actives seulement pour l'espace public). */
    public static function toutes(bool $activesSeulement = true): array
    {
        $sql = 'SELECT f.*,
                       (SELECT COUNT(*) FROM niveaux n WHERE n.filiere_id = f.id) AS nb_niveaux
                FROM filieres f'
             . ($activesSeulement ? ' WHERE f.actif = 1' : '')
             . ' ORDER BY f.ordre, f.nom';

        return Database::connexion()->query($sql)->fetchAll();
    }

    public static function trouver(int $id, bool $activeSeulement = false): ?array
    {
        $sql = 'SELECT * FROM filieres WHERE id = ?' . ($activeSeulement ? ' AND actif = 1' : '');
        $stmt = Database::connexion()->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function nomExiste(string $nom, ?int $saufId = null): bool
    {
        $stmt = Database::connexion()->prepare('SELECT COUNT(*) FROM filieres WHERE nom = ? AND id <> ?');
        $stmt->execute([$nom, $saufId ?? 0]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public static function creer(array $d): int
    {
        $stmt = Database::connexion()->prepare(
            'INSERT INTO filieres (nom, description, icone, ordre, actif) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$d['nom'], $d['description'], $d['icone'], $d['ordre'], $d['actif']]);
        return (int) Database::connexion()->lastInsertId();
    }

    public static function modifier(int $id, array $d): void
    {
        $stmt = Database::connexion()->prepare(
            'UPDATE filieres SET nom = ?, description = ?, icone = ?, ordre = ?, actif = ? WHERE id = ?'
        );
        $stmt->execute([$d['nom'], $d['description'], $d['icone'], $d['ordre'], $d['actif'], $id]);
    }

    /** Nombre de niveaux rattachés (une filière utilisée ne peut pas être supprimée). */
    public static function nombreNiveaux(int $id): int
    {
        $stmt = Database::connexion()->prepare('SELECT COUNT(*) FROM niveaux WHERE filiere_id = ?');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn();
    }

    public static function supprimer(int $id): void
    {
        $stmt = Database::connexion()->prepare('DELETE FROM filieres WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function compter(): int
    {
        return (int) Database::connexion()->query('SELECT COUNT(*) FROM filieres')->fetchColumn();
    }
}
