<?php
/**
 * Mise en forme des dates, tailles et textes en français.
 */

const MOIS_FR = [1 => 'janvier', 'février', 'mars', 'avril', 'mai', 'juin',
    'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];

/** "2026-11-21 10:30:00" => "21 novembre 2026" */
function date_fr(?string $date): string
{
    if (!$date) {
        return '';
    }
    $t = strtotime($date);
    return date('j', $t) . ' ' . MOIS_FR[(int) date('n', $t)] . ' ' . date('Y', $t);
}

/** "2026-11-21 10:30:00" => "21 novembre 2026 à 10:30" */
function date_heure_fr(?string $date): string
{
    if (!$date) {
        return '';
    }
    return date_fr($date) . ' à ' . date('H:i', strtotime($date));
}

/** 2411724 => "2,3 Mo" */
function taille_lisible(?int $octets): string
{
    if (!$octets) {
        return '';
    }
    if ($octets < 1024) {
        return $octets . ' o';
    }
    if ($octets < 1048576) {
        return number_format($octets / 1024, 0, ',', ' ') . ' Ko';
    }
    return number_format($octets / 1048576, 1, ',', ' ') . ' Mo';
}

/** Coupe un texte trop long en ajoutant "…" */
function tronquer(?string $texte, int $max = 140): string
{
    $texte = trim((string) $texte);
    return mb_strlen($texte) > $max ? rtrim(mb_substr($texte, 0, $max - 1)) . '…' : $texte;
}

/** "cours.PDF" => "pdf" */
function extension_fichier(?string $nom): string
{
    return strtolower(pathinfo((string) $nom, PATHINFO_EXTENSION));
}

/** "1 matière" / "3 matières" */
function pluriel(int $n, string $singulier, string $pluriel): string
{
    return $n . ' ' . ($n > 1 ? $pluriel : $singulier);
}

/** Libellé lisible d'un rôle d'administrateur. */
function libelle_role(string $role): string
{
    return $role === 'super_admin' ? 'Super administrateur' : 'Administrateur';
}

/** Libellé lisible d'un type de contenu. */
function libelle_type(string $type, ?string $nomFichier = null): string
{
    return match ($type) {
        'youtube' => 'Vidéo YouTube',
        'lien'    => 'Lien externe',
        'fichier' => 'Document ' . strtoupper(extension_fichier($nomFichier)),
        default   => $type,
    };
}
