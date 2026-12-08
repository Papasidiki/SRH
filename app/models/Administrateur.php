<?php
/**
 * Modèle Administrateur : requêtes SQL sur la table `administrateurs`.
 * Les comptes ne sont jamais supprimés : ils sont désactivés (actif = 0).
 */
class Administrateur
{
    public static function tous(): array
    {
        return Database::connexion()->query(
            'SELECT a.*, CONCAT(c.prenom, \' \', c.nom) AS createur,
                    ((SELECT COUNT(*) FROM cours WHERE publie_par = a.id)
                     + (SELECT COUNT(*) FROM ressources WHERE publie_par = a.id)) AS nb_publications
             FROM administrateurs a
             LEFT JOIN administrateurs c ON c.id = a.cree_par
             ORDER BY a.role = \'super_admin\' DESC, a.actif DESC, a.nom, a.prenom'
        )->fetchAll();
    }

    public static function trouver(int $id): ?array
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM administrateurs WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function trouverParEmail(string $email): ?array
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM administrateurs WHERE email = ?');
        $stmt->execute([mb_strtolower($email)]);
        return $stmt->fetch() ?: null;
    }

    public static function emailExiste(string $email, ?int $saufId = null): bool
    {
        $stmt = Database::connexion()->prepare('SELECT COUNT(*) FROM administrateurs WHERE email = ? AND id <> ?');
        $stmt->execute([mb_strtolower($email), $saufId ?? 0]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /** Crée un compte. Le mot de passe est haché avec password_hash() (jamais stocké en clair). */
    public static function creer(array $d, ?int $creePar, bool $doitChangerMdp = true): int
    {
        $stmt = Database::connexion()->prepare(
            'INSERT INTO administrateurs (nom, prenom, email, mot_de_passe, role, actif, doit_changer_mdp, cree_par)
             VALUES (?, ?, ?, ?, ?, 1, ?, ?)'
        );
        $stmt->execute([
            $d['nom'], $d['prenom'], mb_strtolower($d['email']),
            password_hash($d['mot_de_passe'], PASSWORD_DEFAULT),
            $d['role'], $doitChangerMdp ? 1 : 0, $creePar,
        ]);
        return (int) Database::connexion()->lastInsertId();
    }

    public static function modifier(int $id, array $d): void
    {
        $stmt = Database::connexion()->prepare(
            'UPDATE administrateurs SET nom = ?, prenom = ?, email = ?, role = ? WHERE id = ?'
        );
        $stmt->execute([$d['nom'], $d['prenom'], mb_strtolower($d['email']), $d['role'], $id]);
    }

    public static function definirActif(int $id, bool $actif): void
    {
        $stmt = Database::connexion()->prepare('UPDATE administrateurs SET actif = ? WHERE id = ?');
        $stmt->execute([$actif ? 1 : 0, $id]);
    }

    public static function changerMotDePasse(int $id, string $mdp, bool $doitChanger): void
    {
        $stmt = Database::connexion()->prepare(
            'UPDATE administrateurs SET mot_de_passe = ?, doit_changer_mdp = ? WHERE id = ?'
        );
        $stmt->execute([password_hash($mdp, PASSWORD_DEFAULT), $doitChanger ? 1 : 0, $id]);
    }

    public static function enregistrerConnexion(int $id): void
    {
        $stmt = Database::connexion()->prepare('UPDATE administrateurs SET derniere_connexion = NOW() WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function compter(bool $actifsSeulement = false): int
    {
        $sql = 'SELECT COUNT(*) FROM administrateurs' . ($actifsSeulement ? ' WHERE actif = 1' : '');
        return (int) Database::connexion()->query($sql)->fetchColumn();
    }

    public static function compterSuperAdminsActifs(): int
    {
        return (int) Database::connexion()
            ->query("SELECT COUNT(*) FROM administrateurs WHERE role = 'super_admin' AND actif = 1")
            ->fetchColumn();
    }
}
