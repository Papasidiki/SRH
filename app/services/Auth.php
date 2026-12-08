<?php
/**
 * Service d'authentification des administrateurs.
 *
 * - Mots de passe vérifiés avec password_verify().
 * - Nouvel identifiant de session à chaque connexion (anti vol de session).
 * - Blocage temporaire après trop d'échecs (anti force brute).
 * - Déconnexion automatique après 2 heures d'inactivité.
 * - Le compte est relu en base à chaque page : un compte désactivé
 *   est déconnecté immédiatement.
 */
class Auth
{
    private const MAX_ECHECS_EMAIL = 5;     // par adresse e-mail
    private const MAX_ECHECS_IP    = 20;    // par adresse IP
    private const FENETRE_MINUTES  = 15;
    private const INACTIVITE_MAX   = 7200;  // secondes

    private static ?array $courant = null;
    private static bool $charge = false;

    /** Tente une connexion. Renvoie null si elle réussit, sinon un message d'erreur. */
    public static function connecter(string $email, string $motDePasse): ?string
    {
        $email = mb_strtolower(trim($email));
        $ip    = ip_client();

        if (self::tropDEchecs($email, $ip)) {
            return 'Trop de tentatives de connexion. Réessayez dans ' . self::FENETRE_MINUTES . ' minutes.';
        }

        $admin = Administrateur::trouverParEmail($email);

        // Même si le compte n'existe pas, on vérifie un mot de passe factice :
        // le temps de réponse ne révèle donc pas si l'adresse existe.
        $hash = $admin['mot_de_passe'] ?? password_hash('compte-inexistant', PASSWORD_DEFAULT);
        $motDePasseCorrect = password_verify($motDePasse, $hash) && $admin !== null;

        if (!$motDePasseCorrect) {
            self::enregistrerEchec($email, $ip);
            return 'Adresse e-mail ou mot de passe incorrect.';
        }

        if ((int) $admin['actif'] !== 1) {
            return 'Ce compte est désactivé. Contactez le super administrateur.';
        }

        // Connexion réussie
        session_regenerate_id(true);
        unset($_SESSION['_csrf']);
        $_SESSION['admin_id'] = (int) $admin['id'];
        $_SESSION['derniere_activite'] = time();

        if (password_needs_rehash($admin['mot_de_passe'], PASSWORD_DEFAULT)) {
            Administrateur::changerMotDePasse((int) $admin['id'], $motDePasse, (bool) $admin['doit_changer_mdp']);
        }

        self::effacerEchecs($email);
        Administrateur::enregistrerConnexion((int) $admin['id']);
        Log::ajouter('connexion', null, null, null, (int) $admin['id']);

        self::$charge = false;
        return null;
    }

    /** Administrateur connecté (relu en base), ou null. */
    public static function utilisateur(): ?array
    {
        if (self::$charge) {
            return self::$courant;
        }
        self::$charge  = true;
        self::$courant = null;

        $id = $_SESSION['admin_id'] ?? null;
        if (!$id) {
            return null;
        }

        if (time() - (int) ($_SESSION['derniere_activite'] ?? 0) > self::INACTIVITE_MAX) {
            self::fermerSession();
            flash('info', 'Votre session a expiré après une longue inactivité. Veuillez vous reconnecter.');
            return null;
        }

        $admin = Administrateur::trouver((int) $id);
        if (!$admin || (int) $admin['actif'] !== 1) {
            self::fermerSession();
            return null;
        }

        $_SESSION['derniere_activite'] = time();
        return self::$courant = $admin;
    }

    public static function id(): ?int
    {
        $admin = self::utilisateur();
        return $admin ? (int) $admin['id'] : null;
    }

    public static function estSuperAdmin(): bool
    {
        return (self::utilisateur()['role'] ?? '') === 'super_admin';
    }

    /** À appeler en haut de chaque page d'administration. */
    public static function exigerConnexion(): array
    {
        $admin = self::utilisateur();
        if (!$admin) {
            rediriger('admin/login.php');
        }
        return $admin;
    }

    /** Bloque l'accès (erreur 403) si l'utilisateur n'est pas super administrateur. */
    public static function exigerSuperAdmin(): void
    {
        if (!self::estSuperAdmin()) {
            abandonner(403, 'Accès réservé', 'Cette page est réservée au super administrateur.');
        }
    }

    public static function deconnecter(): void
    {
        if (self::id()) {
            Log::ajouter('deconnexion');
        }
        self::fermerSession();
    }

    private static function fermerSession(): void
    {
        unset($_SESSION['admin_id'], $_SESSION['derniere_activite'], $_SESSION['_csrf']);
        session_regenerate_id(true);
        self::$courant = null;
        self::$charge  = true;
    }

    // --- Limitation des tentatives ---

    private static function tropDEchecs(string $email, string $ip): bool
    {
        $pdo = Database::connexion();

        // Nettoyage des anciennes tentatives (plus d'un jour)
        $pdo->exec('DELETE FROM tentatives_connexion WHERE date_tentative < NOW() - INTERVAL 1 DAY');

        $stmt = $pdo->prepare(
            'SELECT
                SUM(email = ?) AS par_email,
                SUM(adresse_ip = ?) AS par_ip
             FROM tentatives_connexion
             WHERE date_tentative > NOW() - INTERVAL ' . self::FENETRE_MINUTES . ' MINUTE'
        );
        $stmt->execute([$email, $ip]);
        $r = $stmt->fetch();

        return (int) $r['par_email'] >= self::MAX_ECHECS_EMAIL || (int) $r['par_ip'] >= self::MAX_ECHECS_IP;
    }

    private static function enregistrerEchec(string $email, string $ip): void
    {
        $stmt = Database::connexion()->prepare(
            'INSERT INTO tentatives_connexion (email, adresse_ip) VALUES (?, ?)'
        );
        $stmt->execute([mb_substr($email, 0, 190), $ip]);
    }

    private static function effacerEchecs(string $email): void
    {
        $stmt = Database::connexion()->prepare('DELETE FROM tentatives_connexion WHERE email = ?');
        $stmt->execute([$email]);
    }

    /** Utilisé aussi par la page d'installation pour limiter les essais de jeton. */
    public static function limiterTentatives(string $cle): bool
    {
        if (self::tropDEchecs($cle, ip_client())) {
            return false;
        }
        return true;
    }

    public static function noterEchec(string $cle): void
    {
        self::enregistrerEchec($cle, ip_client());
    }
}
