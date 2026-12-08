<?php
/**
 * Stockage local (tests sur XAMPP) dans storage/uploads/.
 * Ce dossier est hors de public/ et protégé par .htaccess :
 * les fichiers ne sont accessibles que via public/telecharger.php.
 */
class LocalStorage implements StorageInterface
{
    public function __construct(private string $racine)
    {
    }

    public function nom(): string
    {
        return 'local';
    }

    /** Chemin complet d'un fichier. La clé est vérifiée : impossible de sortir du dossier. */
    private function chemin(string $cle): string
    {
        if (!StorageFactory::cleValide($cle)) {
            throw new RuntimeException('Clé de stockage invalide.');
        }
        return $this->racine . '/' . $cle;
    }

    public function enregistrer(string $cheminSource, string $cle, string $mime): void
    {
        $destination = $this->chemin($cle);
        $dossier = dirname($destination);

        if (!is_dir($dossier) && !mkdir($dossier, 0755, true) && !is_dir($dossier)) {
            throw new RuntimeException('Impossible de créer le dossier de stockage.');
        }

        $ok = is_uploaded_file($cheminSource)
            ? move_uploaded_file($cheminSource, $destination)
            : copy($cheminSource, $destination);

        if (!$ok) {
            throw new RuntimeException('Impossible d\'enregistrer le fichier.');
        }
    }

    public function supprimer(string $cle): void
    {
        $chemin = $this->chemin($cle);
        if (is_file($chemin)) {
            unlink($chemin);
        }
    }

    public function existe(string $cle): bool
    {
        return is_file($this->chemin($cle));
    }

    public function envoyer(string $cle, string $mime, string $nomFichier, bool $enLigne): never
    {
        $chemin = $this->chemin($cle);
        if (!is_file($chemin)) {
            abandonner(404, 'Document introuvable', 'Ce document n\'est plus disponible.');
        }

        // Le PDF s'affiche dans la visionneuse du navigateur : pas de CSP de page HTML ici.
        header_remove('Content-Security-Policy');
        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($chemin));
        header('Content-Disposition: ' . StorageFactory::disposition($nomFichier, $enLigne));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, max-age=3600');

        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        readfile($chemin);
        exit;
    }
}
