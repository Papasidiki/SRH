<?php
/**
 * Connexion unique à la base de données (PDO).
 *
 * Utilisation :  $pdo = Database::connexion();
 *
 * - Les erreurs SQL déclenchent des exceptions (plus faciles à détecter).
 * - Les requêtes préparées sont réellement préparées par MySQL
 *   (ATTR_EMULATE_PREPARES = false) : protection contre les injections SQL.
 * - utf8mb4 : les accents français sont correctement gérés.
 */
class Database
{
    private static ?PDO $pdo = null;

    public static function connexion(?string $nomBase = null): PDO
    {
        // Une base différente est demandée (ex. test sur une copie) : nouvelle connexion
        if ($nomBase !== null) {
            return self::creer($nomBase);
        }

        if (self::$pdo === null) {
            self::$pdo = self::creer();
        }

        return self::$pdo;
    }

    private static function creer(?string $nomBase = null): PDO
    {
        $config = require dirname(__DIR__, 2) . '/config/database.php';
        $base   = $nomBase ?? $config['nom'];

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $config['host'],
            $config['port'],
            $base,
            $config['charset']
        );

        return new PDO($dsn, $config['user'], $config['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
}
