<?php
/**
 * Seule porte d'accès aux documents : telecharger.php?source=cours&id=5[&mode=voir]
 *
 * - La source et l'identifiant sont vérifiés.
 * - La publication doit être visible des étudiants (sauf pour un administrateur connecté).
 * - L'emplacement du fichier est lu en base : jamais dans l'adresse.
 */
class TelechargementController
{
    public function telecharger(): void
    {
        $source = param_texte('source');
        $id     = param_id();

        if (!in_array($source, ['cours', 'ressources'], true) || !$id) {
            abandonner(404, 'Document introuvable', 'Ce document n\'existe pas.');
        }

        $estAdmin    = Auth::utilisateur() !== null;
        $publication = Publication::trouver($source, $id, !$estAdmin);

        if (!$publication || $publication['type'] !== 'fichier' || empty($publication['fichier_url'])) {
            abandonner(404, 'Document introuvable', 'Ce document n\'existe pas ou n\'est plus disponible.');
        }

        $nom       = $publication['fichier_nom_original'] ?: 'document';
        $extension = extension_fichier($nom);
        $mime      = UploadValidator::MIME_OFFICIELS[$extension] ?? 'application/octet-stream';
        $enLigne   = param_texte('mode') === 'voir' && $extension === 'pdf';

        StorageFactory::pour($publication['stockage'] ?: 'local')
            ->envoyer($publication['fichier_url'], $mime, $nom, $enLigne);
    }
}
