<?php
/**
 * Lecture et validation des données envoyées par les formulaires.
 * Toutes les vérifications sont faites côté serveur.
 */

/** Texte envoyé en POST, nettoyé des espaces au début et à la fin. */
function champ(string $cle): string
{
    $valeur = $_POST[$cle] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

/** Nombre entier envoyé en POST (null si absent ou invalide). */
function champ_entier(string $cle): ?int
{
    $valeur = filter_var($_POST[$cle] ?? null, FILTER_VALIDATE_INT);
    return $valeur === false ? null : $valeur;
}

/** Identifiant positif reçu dans l'adresse (GET), ex. ?id=3 */
function param_id(string $cle = 'id'): ?int
{
    $valeur = filter_var($_GET[$cle] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $valeur === false ? null : $valeur;
}

/** Texte reçu dans l'adresse (GET). */
function param_texte(string $cle): string
{
    $valeur = $_GET[$cle] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

function longueur(string $texte): int
{
    return mb_strlen($texte, 'UTF-8');
}

/** Adresse web valide en http:// ou https:// */
function url_valide(string $url): bool
{
    if (longueur($url) > 500 || filter_var($url, FILTER_VALIDATE_URL) === false) {
        return false;
    }
    $schema = strtolower((string) parse_url($url, PHP_URL_SCHEME));
    return in_array($schema, ['http', 'https'], true);
}

/** Le lien pointe-t-il vers YouTube ? */
function url_youtube(string $url): bool
{
    if (!url_valide($url)) {
        return false;
    }
    $hote = strtolower((string) parse_url($url, PHP_URL_HOST));
    return in_array($hote, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtu.be', 'www.youtube-nocookie.com'], true);
}

/** Identifiant de la vidéo YouTube (pour afficher la miniature), ou null. */
function youtube_id(?string $url): ?string
{
    if (!$url || !url_youtube($url)) {
        return null;
    }
    $motifs = [
        '~youtu\.be/([A-Za-z0-9_-]{11})~',
        '~[?&]v=([A-Za-z0-9_-]{11})~',
        '~/(?:embed|shorts|live|v)/([A-Za-z0-9_-]{11})~',
    ];
    foreach ($motifs as $motif) {
        if (preg_match($motif, $url, $m)) {
            return $m[1];
        }
    }
    return null;
}

function email_valide(string $email): bool
{
    return longueur($email) <= 190 && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/** Renvoie un message d'erreur si le mot de passe est trop faible, sinon null. */
function erreur_mot_de_passe(string $mdp): ?string
{
    if (longueur($mdp) < 10) {
        return 'Le mot de passe doit contenir au moins 10 caractères.';
    }
    if (strlen($mdp) > 72) {
        return 'Le mot de passe ne doit pas dépasser 72 caractères.';
    }
    if (!preg_match('/[A-Za-z]/', $mdp) || !preg_match('/\d/', $mdp)) {
        return 'Le mot de passe doit contenir au moins une lettre et un chiffre.';
    }
    return null;
}

/** Mot de passe temporaire aléatoire et lisible (sans caractères ambigus). */
function generer_mot_de_passe(int $longueur = 12): string
{
    $lettres  = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKMNPQRSTUVWXYZ';
    $chiffres = '23456789';
    $tous     = $lettres . $chiffres;

    $mdp = $lettres[random_int(0, strlen($lettres) - 1)] . $chiffres[random_int(0, strlen($chiffres) - 1)];
    for ($i = 2; $i < $longueur; $i++) {
        $mdp .= $tous[random_int(0, strlen($tous) - 1)];
    }
    return str_shuffle($mdp);
}

/** Échappe % et _ pour une recherche LIKE (ils ont un sens spécial en SQL). */
function like_echapper(string $texte): string
{
    return '%' . addcslashes($texte, '%_\\') . '%';
}
