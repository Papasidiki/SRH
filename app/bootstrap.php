<?php
/**
 * Point de démarrage commun à TOUTES les pages.
 *
 * Chaque page de public/ commence par :
 *     require dirname(__DIR__) . '/app/bootstrap.php';
 *
 * Ce fichier :
 *  1. définit les chemins principaux ;
 *  2. lit la configuration (.env + config/) ;
 *  3. charge les fonctions utilitaires (helpers) ;
 *  4. active le chargement automatique des classes ;
 *  5. démarre une session sécurisée et envoie les en-têtes de sécurité.
 */

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', __DIR__);
define('PUBLIC_PATH', BASE_PATH . '/public');
define('STORAGE_PATH', BASE_PATH . '/storage');

// --- 1. Configuration ---
require APP_PATH . '/helpers/env.php';
env_charger(BASE_PATH . '/.env');

/**
 * Lit une valeur de configuration avec la notation "fichier.cle".
 * Exemple : config('app.nom'), config('app.stockage.driver')
 */
function config(string $cle, mixed $defaut = null): mixed
{
    static $config = null;

    if ($config === null) {
        $config = [
            'app'      => require BASE_PATH . '/config/app.php',
            'database' => require BASE_PATH . '/config/database.php',
        ];
    }

    $valeur = $config;
    foreach (explode('.', $cle) as $partie) {
        if (!is_array($valeur) || !array_key_exists($partie, $valeur)) {
            return $defaut;
        }
        $valeur = $valeur[$partie];
    }

    return $valeur;
}

date_default_timezone_set(config('app.timezone', 'UTC'));

// --- 2. Affichage des erreurs : visible en local, masqué en production ---
$modeDev = config('app.env') === 'local';
error_reporting(E_ALL);
ini_set('display_errors', $modeDev ? '1' : '0');
ini_set('log_errors', '1');

// --- 3. Fonctions utilitaires ---
require APP_PATH . '/helpers/securite.php';
require APP_PATH . '/helpers/url.php';
require APP_PATH . '/helpers/flash.php';
require APP_PATH . '/helpers/validation.php';
require APP_PATH . '/helpers/format.php';
require APP_PATH . '/helpers/icones.php';
require APP_PATH . '/helpers/vue.php';

// --- 4. Chargement automatique des classes ---
// "new FiliereAdminController()" charge automatiquement le bon fichier.
spl_autoload_register(function (string $classe): void {
    $dossiers = ['controllers', 'controllers/admin', 'models', 'services', 'services/storage'];
    foreach ($dossiers as $dossier) {
        $fichier = APP_PATH . '/' . $dossier . '/' . $classe . '.php';
        if (is_file($fichier)) {
            require $fichier;
            return;
        }
    }
});

// --- Erreur non prévue : page d'erreur propre (détails seulement en local) ---
set_exception_handler(function (Throwable $e) use ($modeDev): void {
    error_log((string) $e);
    if (!headers_sent()) {
        http_response_code(500);
    }
    if ($modeDev) {
        echo '<pre>' . e((string) $e) . '</pre>';
        return;
    }
    try {
        vue('erreurs/erreur', [
            'code'    => 500,
            'titre'   => 'Une erreur est survenue',
            'message' => 'Le service est momentanément indisponible. Veuillez réessayer dans quelques instants.',
        ]);
    } catch (Throwable) {
        echo 'Une erreur est survenue.';
    }
});

// --- 5. Session et en-têtes de sécurité ---
demarrer_session();
envoyer_entetes_securite();
