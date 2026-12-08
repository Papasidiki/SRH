<?php
/**
 * Contrôle des fichiers envoyés par les administrateurs.
 *
 * Vérifie, dans cet ordre :
 *  1. que l'envoi s'est bien passé ;
 *  2. la taille (limite UPLOAD_MAX_MB du .env) ;
 *  3. l'extension (pdf, doc, docx, ppt, pptx uniquement) ;
 *  4. le VRAI type du contenu (finfo), qui doit correspondre à l'extension ;
 *  5. la signature binaire du fichier (les premiers octets) ;
 *  6. pour docx/pptx : la présence de la structure Word / PowerPoint.
 *
 * Un fichier PHP renommé en ".pdf" est donc refusé.
 */
class UploadValidator
{
    /** Type MIME envoyé au navigateur lors du téléchargement. */
    public const MIME_OFFICIELS = [
        'pdf'  => 'application/pdf',
        'doc'  => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'ppt'  => 'application/vnd.ms-powerpoint',
        'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
    ];

    private const SIGNATURES = [
        'pdf'  => '%PDF-',
        'doc'  => "\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1",
        'ppt'  => "\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1",
        'docx' => "PK\x03\x04",
        'pptx' => "PK\x03\x04",
    ];

    private const STRUCTURE_OFFICE = [
        'docx' => 'word/',
        'pptx' => 'ppt/',
    ];

    /**
     * @param array $fichier Élément de $_FILES, ex. $_FILES['fichier']
     * @return array{chemin:string, nom:string, extension:string, mime:string, taille:int}
     * @throws InvalidArgumentException avec un message en français
     */
    public static function valider(array $fichier): array
    {
        $maxMo     = (int) config('app.stockage.taille_max_mo', 20);
        $maxOctets = $maxMo * 1024 * 1024;

        if (!isset($fichier['error']) || is_array($fichier['error'])) {
            throw new InvalidArgumentException('Fichier invalide.');
        }

        switch ($fichier['error']) {
            case UPLOAD_ERR_OK:
                break;
            case UPLOAD_ERR_NO_FILE:
                throw new InvalidArgumentException('Veuillez choisir un fichier.');
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                throw new InvalidArgumentException("Le fichier dépasse la taille maximale autorisée ({$maxMo} Mo).");
            default:
                throw new InvalidArgumentException('L\'envoi du fichier a échoué. Veuillez réessayer.');
        }

        $chemin = (string) $fichier['tmp_name'];
        if (!is_uploaded_file($chemin) && !self::estFichierDeTest($chemin)) {
            throw new InvalidArgumentException('Fichier invalide.');
        }

        $taille = (int) filesize($chemin);
        if ($taille <= 0) {
            throw new InvalidArgumentException('Le fichier est vide.');
        }
        if ($taille > $maxOctets) {
            throw new InvalidArgumentException("Le fichier dépasse la taille maximale autorisée ({$maxMo} Mo).");
        }

        $nom = self::nettoyerNom((string) $fichier['name']);
        $extension = extension_fichier($nom);
        $autorisees = config('app.stockage.extensions', []);

        if (!isset($autorisees[$extension])) {
            throw new InvalidArgumentException('Format non autorisé. Formats acceptés : PDF, DOC, DOCX, PPT, PPTX.');
        }

        $mimeReel = (new finfo(FILEINFO_MIME_TYPE))->file($chemin);
        if (!in_array($mimeReel, $autorisees[$extension], true)) {
            throw new InvalidArgumentException("Le contenu du fichier ne correspond pas à un document .{$extension} valide.");
        }

        $debut = (string) file_get_contents($chemin, false, null, 0, 8);
        if (!str_starts_with($debut, self::SIGNATURES[$extension])) {
            throw new InvalidArgumentException("Le contenu du fichier ne correspond pas à un document .{$extension} valide.");
        }

        if (isset(self::STRUCTURE_OFFICE[$extension])
            && !str_contains((string) file_get_contents($chemin), self::STRUCTURE_OFFICE[$extension])) {
            throw new InvalidArgumentException("Le fichier n'est pas un document .{$extension} valide.");
        }

        return [
            'chemin'    => $chemin,
            'nom'       => $nom,
            'extension' => $extension,
            'mime'      => self::MIME_OFFICIELS[$extension],
            'taille'    => $taille,
        ];
    }

    /**
     * Nom d'origine nettoyé (affiché aux étudiants et proposé au téléchargement).
     * Le fichier est de toute façon stocké sous un nom aléatoire.
     */
    public static function nettoyerNom(string $nom): string
    {
        $nom = basename(str_replace('\\', '/', $nom));
        $nom = preg_replace('/[\x00-\x1F\x7F<>:"\/\\\\|?*]+/u', '_', $nom) ?? '';
        $nom = trim(preg_replace('/\s+/u', ' ', $nom) ?? '', ' ._');

        if (mb_strlen($nom) > 150) {
            $extension = extension_fichier($nom);
            $nom = mb_substr(pathinfo($nom, PATHINFO_FILENAME), 0, 140) . '.' . $extension;
        }

        return $nom !== '' ? $nom : 'document';
    }

    /** Les tests automatiques (ligne de commande) n'utilisent pas de vrai envoi HTTP. */
    private static function estFichierDeTest(string $chemin): bool
    {
        return PHP_SAPI === 'cli' && is_file($chemin);
    }
}
