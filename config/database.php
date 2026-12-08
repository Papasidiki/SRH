<?php
/**
 * Paramètres de connexion à MySQL / MariaDB.
 * Les valeurs viennent du fichier .env.
 */

return [
    'host'    => env('DB_HOST', '127.0.0.1'),
    'port'    => (int) env('DB_PORT', 3306),
    'nom'     => env('DB_NAME', 'tsr_database'),
    'user'    => env('DB_USER', 'root'),
    'pass'    => (string) env('DB_PASS', ''),
    'charset' => 'utf8mb4',
];
