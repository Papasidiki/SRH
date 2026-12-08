<?php
/**
 * Modèle Log : historique des actions administratives (table `logs_activites`).
 */
class Log
{
    public static function ajouter(string $action, ?string $entite = null, ?int $entiteId = null,
                                   ?string $details = null, ?int $adminId = null): void
    {
        $stmt = Database::connexion()->prepare(
            'INSERT INTO logs_activites (admin_id, action, entite, entite_id, details, adresse_ip)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $adminId ?? Auth::id(),
            $action,
            $entite,
            $entiteId,
            $details !== null ? mb_substr($details, 0, 255) : null,
            ip_client(),
        ]);
    }

    public static function recents(int $nombre = 10): array
    {
        return Database::connexion()->query(
            'SELECT l.*, CONCAT(a.prenom, \' \', a.nom) AS admin_nom
             FROM logs_activites l
             LEFT JOIN administrateurs a ON a.id = l.admin_id
             ORDER BY l.date_action DESC, l.id DESC
             LIMIT ' . (int) $nombre
        )->fetchAll();
    }

    /** Phrase lisible pour une action. */
    public static function libelle(array $log): string
    {
        $actions = [
            'connexion'     => 's\'est connecté(e)',
            'deconnexion'   => 's\'est déconnecté(e)',
            'creation'      => 'a ajouté',
            'modification'  => 'a modifié',
            'suppression'   => 'a supprimé',
            'activation'    => 'a activé',
            'desactivation' => 'a désactivé',
            'reinitialisation_mdp' => 'a réinitialisé le mot de passe de',
            'changement_mdp' => 'a changé son mot de passe',
            'installation'  => 'a installé la plateforme',
        ];
        $entites = [
            'filiere' => 'la filière', 'niveau' => 'le niveau', 'semestre' => 'le semestre',
            'matiere' => 'la matière', 'cours' => 'le cours', 'exercices' => 'l\'exercice',
            'annales' => 'l\'annale', 'competences' => 'la compétence', 'administrateur' => 'le compte',
        ];

        $texte = $actions[$log['action']] ?? $log['action'];
        if ($log['action'] !== 'reinitialisation_mdp' && $log['entite'] && isset($entites[$log['entite']])) {
            $texte .= ' ' . $entites[$log['entite']];
        }
        if ($log['details']) {
            $texte .= ' « ' . $log['details'] . ' »';
        }
        return $texte;
    }
}
