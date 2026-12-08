<?php
/**
 * Fonctions de sécurité : XSS, CSRF, session, en-têtes HTTP.
 */

/**
 * Protection XSS : à utiliser pour TOUT texte affiché dans le HTML.
 * Exemple : <h1><?= e($filiere['nom']) ?></h1>
 */
function e(mixed $valeur): string
{
    return htmlspecialchars((string) ($valeur ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Démarre une session PHP avec des réglages sûrs :
 * - cookie inaccessible au JavaScript (HttpOnly) ;
 * - cookie non envoyé par les autres sites (SameSite=Lax) ;
 * - cookie réservé au HTTPS quand le site est en HTTPS ;
 * - identifiants de session inventés refusés (strict mode).
 */
function demarrer_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.gc_maxlifetime', '7200');

    session_name('SRH_SESSION');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => url_base() . '/',
        'secure'   => est_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

function est_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443');
}

/**
 * En-têtes HTTP de sécurité envoyés avec chaque page.
 */
function envoyer_entetes_securite(): void
{
    if (headers_sent()) {
        return;
    }

    header_remove('X-Powered-By');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    header("Content-Security-Policy: default-src 'self'; "
        . "img-src 'self' data: https://i.ytimg.com; "
        . "style-src 'self' https://fonts.googleapis.com; "
        . "font-src 'self' https://fonts.gstatic.com; "
        . "script-src 'self'; object-src 'none'; base-uri 'self'; "
        . "form-action 'self'; frame-ancestors 'self'");

    if (est_https()) {
        header('Strict-Transport-Security: max-age=31536000');
    }
}

// ---------------------------------------------------------------------
// CSRF : chaque formulaire envoie un jeton secret propre à la session.
// Un site malveillant ne connaît pas ce jeton et ne peut donc pas
// faire agir un administrateur connecté à son insu.
// ---------------------------------------------------------------------

function csrf_jeton(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

/** Champ caché à placer dans chaque <form method="post">. */
function csrf_champ(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_jeton()) . '">';
}

/** Vérifie le jeton ; arrête la requête s'il est absent ou faux. */
function csrf_verifier(): void
{
    $recu = $_POST['_csrf'] ?? '';

    if (!is_string($recu) || empty($_SESSION['_csrf']) || !hash_equals($_SESSION['_csrf'], $recu)) {
        // Code 403 (Apache ne connaît pas le code 419 et le transformerait en erreur 500)
        abandonner(403, 'Session expirée', 'Le formulaire a expiré ou n\'est pas valide. Rechargez la page et réessayez.');
    }
}

function est_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function ip_client(): string
{
    return substr((string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
}
