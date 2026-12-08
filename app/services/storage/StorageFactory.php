<?php
/**
 * Fabrique : renvoie le bon service de stockage.
 *
 *   StorageFactory::actuel()      => fournisseur choisi dans .env (nouveaux fichiers)
 *   StorageFactory::pour('local') => fournisseur d'un fichier déjà enregistré
 */
class StorageFactory
{
    public static function actuel(): StorageInterface
    {
        return self::pour((string) config('app.stockage.driver', 'local'));
    }

    public static function pour(string $driver): StorageInterface
    {
        return match ($driver) {
            'local' => new LocalStorage(STORAGE_PATH . '/uploads'),
            's3'    => new S3Storage(config('app.stockage.s3', [])),
            default => throw new RuntimeException("Fournisseur de stockage inconnu : {$driver}"),
        };
    }

    /** Nouvelle clé aléatoire et impossible à deviner, rangée par année/mois. */
    public static function nouvelleCle(): string
    {
        return date('Y/m') . '/' . bin2hex(random_bytes(16));
    }

    public static function cleValide(string $cle): bool
    {
        return (bool) preg_match('#^\d{4}/\d{2}/[a-f0-9]{32}$#', $cle);
    }

    /** En-tête Content-Disposition (nom de fichier sûr, accents compris). */
    public static function disposition(string $nomFichier, bool $enLigne): string
    {
        $ascii = preg_replace('/[^A-Za-z0-9._ -]/', '_', $nomFichier) ?: 'document';
        return ($enLigne ? 'inline' : 'attachment')
            . '; filename="' . $ascii . '"; filename*=UTF-8\'\'' . rawurlencode($nomFichier);
    }
}
