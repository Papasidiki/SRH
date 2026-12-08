<?php
/**
 * Modèle Categorie : les 4 catégories de ressources (table `categories_ressources`).
 *  - cours       => table `cours`
 *  - exercices, annales, competences => table `ressources`
 */
class Categorie
{
    /** Toutes les catégories, indexées par leur code. */
    public static function toutes(): array
    {
        static $cache = null;
        if ($cache === null) {
            $cache = [];
            $lignes = Database::connexion()
                ->query('SELECT * FROM categories_ressources ORDER BY ordre')
                ->fetchAll();
            foreach ($lignes as $ligne) {
                $cache[$ligne['code']] = $ligne;
            }
        }
        return $cache;
    }

    public static function trouver(string $code): ?array
    {
        return self::toutes()[$code] ?? null;
    }

    public static function existe(string $code): bool
    {
        return self::trouver($code) !== null;
    }
}
