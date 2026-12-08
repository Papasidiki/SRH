<?php
/**
 * Contrat commun à tous les fournisseurs de stockage.
 *
 * L'application ne manipule que cette interface : pour changer de
 * fournisseur (local, S3, R2...), il suffit de modifier STORAGE_DRIVER
 * dans .env, sans réécrire le reste du code.
 *
 * Une "clé" identifie un fichier, ex. "2026/11/3f9a...c2" (nom aléatoire,
 * sans extension). Elle est enregistrée en base dans la colonne fichier_url.
 */
interface StorageInterface
{
    /** Nom du fournisseur, enregistré dans la colonne `stockage` ("local", "s3"). */
    public function nom(): string;

    /** Copie le fichier $cheminSource sous la clé $cle. */
    public function enregistrer(string $cheminSource, string $cle, string $mime): void;

    public function supprimer(string $cle): void;

    public function existe(string $cle): bool;

    /**
     * Envoie le fichier au navigateur.
     * $enLigne = true : affichage dans le navigateur (PDF), sinon téléchargement.
     */
    public function envoyer(string $cle, string $mime, string $nomFichier, bool $enLigne): never;
}
