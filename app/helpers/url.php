<?php
/**
 * Fonctions pour construire les adresses du site.
 * L'adresse de base vient de APP_URL dans .env : aucun lien n'est écrit en dur.
 */

/** Chemin de base du site, ex. "/SRC" en local, "" en ligne. */
function url_base(): string
{
    static $base = null;
    if ($base === null) {
        $base = rtrim((string) parse_url(config('app.url', ''), PHP_URL_PATH), '/');
    }
    return $base;
}

/** url('filiere.php?id=1') => /SRC/filiere.php?id=1 */
function url(string $chemin = ''): string
{
    return url_base() . '/' . ltrim($chemin, '/');
}

/** Fichier du dossier public/assets avec numéro de version (évite le cache périmé). */
function asset(string $chemin): string
{
    $fichier = PUBLIC_PATH . '/assets/' . ltrim($chemin, '/');
    $version = is_file($fichier) ? filemtime($fichier) : 0;
    return url('assets/' . ltrim($chemin, '/')) . '?v=' . $version;
}

/** Redirige vers une page du site puis arrête le script. */
function rediriger(string $chemin): never
{
    header('Location: ' . url($chemin));
    exit;
}

/** Nom du script actuel, ex. "filieres.php". */
function page_actuelle(): string
{
    return basename((string) ($_SERVER['SCRIPT_NAME'] ?? ''));
}
