<?php
/**
 * Affichage des vues (fichiers HTML de app/views/).
 *
 * vue('public/accueil', ['filieres' => $filieres]);
 *   1. rend app/views/public/accueil.php avec la variable $filieres ;
 *   2. place le résultat dans la mise en page app/views/layouts/public.php.
 */

function vue(string $vue, array $donnees = [], string $layout = 'public'): void
{
    $contenu = rendre($vue, $donnees);
    echo rendre('layouts/' . $layout, $donnees + ['contenu' => $contenu]);
}

/** Rend un fichier de vue et renvoie le HTML produit (sans l'afficher). */
function rendre(string $vue, array $donnees = []): string
{
    $fichier = APP_PATH . '/views/' . $vue . '.php';
    if (!is_file($fichier)) {
        throw new RuntimeException("Vue introuvable : {$vue}");
    }

    extract($donnees, EXTR_SKIP);
    ob_start();
    require $fichier;
    return ob_get_clean();
}

/** Morceau de page réutilisable (app/views/partials/...). */
function partial(string $nom, array $donnees = []): string
{
    return rendre('partials/' . $nom, $donnees);
}

/** Message d'erreur sous un champ de formulaire. */
function erreur_champ(array $erreurs, string $champ): string
{
    return isset($erreurs[$champ])
        ? '<p class="champ-erreur" id="err-' . e($champ) . '">' . e($erreurs[$champ]) . '</p>'
        : '';
}

/** Attributs d'accessibilité d'un champ en erreur. */
function aria_invalide(array $erreurs, string $champ): string
{
    return isset($erreurs[$champ]) ? ' aria-invalid="true" aria-describedby="err-' . e($champ) . '"' : '';
}

/** Attribut "selected" pour une option de liste déroulante. */
function selectionne(mixed $valeur, mixed $attendu): string
{
    return (string) $valeur === (string) $attendu ? ' selected' : '';
}

/** Affiche une page d'erreur (404, 403...) puis arrête le script. */
function abandonner(int $code, string $titre = '', string $message = ''): never
{
    $titres = [
        403 => 'Accès refusé',
        404 => 'Page introuvable',
        419 => 'Session expirée',
        429 => 'Trop de tentatives',
    ];
    $messages = [
        403 => 'Vous n\'avez pas les droits nécessaires pour accéder à cette page.',
        404 => 'La page demandée n\'existe pas ou n\'est plus disponible.',
    ];

    http_response_code($code);
    vue('erreurs/erreur', [
        'titre'   => $titre ?: ($titres[$code] ?? 'Erreur'),
        'code'    => $code,
        'message' => $message ?: ($messages[$code] ?? 'Une erreur est survenue.'),
    ]);
    exit;
}
