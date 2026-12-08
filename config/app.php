<?php
/**
 * Configuration générale de l'application.
 * Les valeurs viennent du fichier .env (voir .env.example).
 */

return [
    'nom'      => env('APP_NAME', 'SRH - Student Resource Hub'),
    'sigle'    => 'SRH',
    'slogan'   => 'Toutes vos ressources universitaires réunies au même endroit.',
    'env'      => env('APP_ENV', 'production'),
    'url'      => rtrim((string) env('APP_URL', ''), '/'),
    'timezone' => env('APP_TIMEZONE', 'UTC'),

    'install' => [
        'active' => (bool) env('INSTALL_ENABLED', false),
        'jeton'  => (string) env('INSTALL_TOKEN', ''),
    ],

    'stockage' => [
        'driver'        => env('STORAGE_DRIVER', 'local'),
        'taille_max_mo' => (int) env('UPLOAD_MAX_MB', 20),
        // Extensions autorisées => types MIME réels acceptés pour chacune (détectés par finfo).
        // La signature binaire du fichier est vérifiée en plus (voir UploadValidator).
        'extensions' => [
            'pdf'  => ['application/pdf'],
            'doc'  => ['application/msword', 'application/vnd.ms-office', 'application/CDFV2', 'application/x-ole-storage', 'application/octet-stream'],
            'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream'],
            'ppt'  => ['application/vnd.ms-powerpoint', 'application/vnd.ms-office', 'application/CDFV2', 'application/x-ole-storage', 'application/octet-stream'],
            'pptx' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation', 'application/zip', 'application/octet-stream'],
        ],
        's3' => [
            'endpoint'   => env('S3_ENDPOINT', ''),
            'region'     => env('S3_REGION', ''),
            'bucket'     => env('S3_BUCKET', ''),
            'access_key' => env('S3_ACCESS_KEY', ''),
            'secret_key' => env('S3_SECRET_KEY', ''),
        ],
    ],
];
