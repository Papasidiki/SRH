<?php
/**
 * Gestion des contenus pédagogiques (administrateurs ET super administrateur) :
 *   ressources.php?categorie=cours        => Cours en ligne  (table `cours`)
 *   ressources.php?categorie=exercices    => Exercices       (table `ressources`)
 *   ressources.php?categorie=annales      => Anciens DS et annales
 *   ressources.php?categorie=competences  => Compétences à apprendre
 *
 * La publication est immédiate : une ressource active est visible
 * par les étudiants dès son enregistrement.
 */
class PublicationAdminController extends AdminController
{
    private string $categorie;
    private array $infosCategorie;

    public function __construct()
    {
        parent::__construct(false);

        $code = param_texte('categorie');
        $infos = Categorie::trouver($code);
        if (!$infos) {
            abandonner(404, 'Catégorie introuvable', 'Choisissez une catégorie dans le menu.');
        }
        $this->categorie = $code;
        $this->infosCategorie = $infos;
    }

    private function adresse(string $suite = ''): string
    {
        return 'admin/ressources.php?categorie=' . $this->categorie . $suite;
    }

    public function gerer(): void
    {
        if (est_post()) {
            csrf_verifier();
            match (champ('action')) {
                'supprimer' => $this->supprimer(),
                'basculer'  => $this->basculer(),
                default     => $this->enregistrer(),
            };
            return;
        }

        if (isset($_GET['nouveau'])) {
            $this->formulaire(null, [], ['actif' => 1, 'type' => 'fichier', 'matiere_id' => param_id('matiere')]);
            return;
        }

        if ($id = param_id('modifier')) {
            $publication = $this->charger($id);
            $this->formulaire($publication, [], $publication);
            return;
        }

        $this->liste();
    }

    private function liste(): void
    {
        $filtres = [
            'categorie'  => $this->categorie,
            'matiere_id' => param_id('matiere'),
            'q'          => mb_substr(param_texte('q'), 0, 100),
        ];

        $this->afficher('publications', $this->infosCategorie['nom'], [
            'categorie'      => $this->categorie,
            'infosCategorie' => $this->infosCategorie,
            'filtres'        => $filtres,
            'resultat'       => Publication::lister($filtres, param_id('page') ?? 1, 15),
            'matieres'       => Matiere::toutes(),
        ]);
    }

    private function formulaire(?array $publication, array $erreurs, array $saisie): void
    {
        $this->afficher('publication_form', ($publication ? 'Modifier' : 'Ajouter') . ' · ' . $this->infosCategorie['nom'], [
            'categorie'      => $this->categorie,
            'infosCategorie' => $this->infosCategorie,
            'publication'    => $publication,
            'erreurs'        => $erreurs,
            'saisie'         => $saisie,
            'matieres'       => Matiere::toutes(),
            'filieres'       => Filiere::toutes(false),
            'tailleMaxMo'    => (int) config('app.stockage.taille_max_mo', 20),
        ]);
    }

    private function charger(int $id): array
    {
        $publication = Publication::trouver(Publication::table($this->categorie), $id);
        if (!$publication || $publication['categorie'] !== $this->categorie) {
            abandonner(404, 'Ressource introuvable', 'Cette ressource n\'existe pas ou a été supprimée.');
        }
        return $publication;
    }

    private function enregistrer(): void
    {
        $id          = champ_entier('id');
        $publication = $id ? $this->charger($id) : null;

        $saisie = [
            'titre'       => champ('titre'),
            'description' => champ('description'),
            'type'        => champ('type'),
            'url'         => champ('url'),
            'matiere_id'  => champ_entier('matiere_id') ?? 0,
            'actif'       => isset($_POST['actif']) ? 1 : 0,
        ];
        $erreurs = [];

        // --- Validation ---
        if ($saisie['titre'] === '' || longueur($saisie['titre']) > 200) {
            $erreurs['titre'] = 'Le titre est obligatoire (200 caractères maximum).';
        }
        if (longueur($saisie['description']) > 5000) {
            $erreurs['description'] = 'La description ne doit pas dépasser 5000 caractères.';
        }
        if (!Matiere::trouver($saisie['matiere_id'])) {
            $erreurs['matiere_id'] = 'Choisissez la matière concernée.';
        }
        if (!in_array($saisie['type'], ['fichier', 'youtube', 'lien'], true)) {
            $erreurs['type'] = 'Choisissez le type de contenu.';
        } elseif ($saisie['type'] === 'youtube' && !url_youtube($saisie['url'])) {
            $erreurs['url'] = 'Collez un lien YouTube valide (https://www.youtube.com/... ou https://youtu.be/...).';
        } elseif ($saisie['type'] === 'lien' && !url_valide($saisie['url'])) {
            $erreurs['url'] = 'Saisissez une adresse valide commençant par https:// ou http://';
        }

        // --- Fichier ---
        $fichier = null;
        $envoi = $_FILES['fichier'] ?? null;
        $fichierChoisi = is_array($envoi) && ($envoi['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
        $garderAncien = $publication && $publication['type'] === 'fichier' && !empty($publication['fichier_url']);

        if (($saisie['type'] === 'fichier') && ($fichierChoisi || !$garderAncien)) {
            try {
                $fichier = UploadValidator::valider($envoi ?? ['error' => UPLOAD_ERR_NO_FILE]);
            } catch (InvalidArgumentException $e) {
                $erreurs['fichier'] = $e->getMessage();
            }
        }

        if ($erreurs) {
            $this->formulaire($publication, $erreurs, $saisie);
            return;
        }

        // --- Données à enregistrer ---
        $donnees = [
            'titre'       => $saisie['titre'],
            'description' => $saisie['description'] !== '' ? $saisie['description'] : null,
            'type'        => $saisie['type'],
            'lien_url'    => $saisie['type'] === 'fichier' ? null : $saisie['url'],
            'matiere_id'  => $saisie['matiere_id'],
            'actif'       => $saisie['actif'],
            'fichier_url' => null, 'fichier_nom_original' => null, 'fichier_mime' => null,
            'fichier_taille' => null, 'stockage' => null,
        ];

        if ($saisie['type'] === 'fichier' && !$fichier && $garderAncien) {
            foreach (['fichier_url', 'fichier_nom_original', 'fichier_mime', 'fichier_taille', 'stockage'] as $champ) {
                $donnees[$champ] = $publication[$champ];
            }
        }

        $stockage   = StorageFactory::actuel();
        $nouvelleCle = null;
        if ($fichier) {
            $nouvelleCle = StorageFactory::nouvelleCle();
            try {
                $stockage->enregistrer($fichier['chemin'], $nouvelleCle, $fichier['mime']);
            } catch (RuntimeException $e) {
                error_log((string) $e);
                $this->formulaire($publication, ['fichier' => 'Le fichier n\'a pas pu être enregistré. Réessayez.'], $saisie);
                return;
            }
            $donnees['fichier_url']          = $nouvelleCle;
            $donnees['fichier_nom_original'] = $fichier['nom'];
            $donnees['fichier_mime']         = $fichier['mime'];
            $donnees['fichier_taille']       = $fichier['taille'];
            $donnees['stockage']             = $stockage->nom();
        }

        try {
            if ($publication) {
                Publication::modifier($this->categorie, $id, $donnees);
            } else {
                $id = Publication::creer($this->categorie, $donnees, (int) $this->admin['id']);
            }
        } catch (Throwable $e) {
            // L'enregistrement en base a échoué : on retire le fichier pour ne pas laisser d'orphelin.
            if ($nouvelleCle) {
                $stockage->supprimer($nouvelleCle);
            }
            throw $e;
        }

        // L'ancien fichier n'est plus utilisé (remplacé ou type changé) : on le supprime.
        if ($publication && $garderAncien && $donnees['fichier_url'] !== $publication['fichier_url']) {
            $this->supprimerFichier($publication);
        }

        Log::ajouter($publication ? 'modification' : 'creation', $this->categorie, $id, $donnees['titre']);
        flash('succes', $publication
            ? 'La ressource « ' . $donnees['titre'] . ' » a été modifiée.'
            : 'La ressource « ' . $donnees['titre'] . ' » a été publiée'
                . ($donnees['actif'] ? ' et est visible par les étudiants.' : ' (masquée aux étudiants).'));
        rediriger($this->adresse());
    }

    private function supprimer(): never
    {
        $publication = $this->charger((int) champ_entier('id'));

        Publication::supprimer($this->categorie, (int) $publication['id']);
        if ($publication['type'] === 'fichier' && !empty($publication['fichier_url'])) {
            $this->supprimerFichier($publication);
        }

        Log::ajouter('suppression', $this->categorie, (int) $publication['id'], $publication['titre']);
        flash('succes', 'La ressource « ' . $publication['titre'] . ' » a été supprimée.');
        rediriger($this->adresse());
    }

    /** Publier / masquer une ressource sans la modifier. */
    private function basculer(): never
    {
        $publication = $this->charger((int) champ_entier('id'));
        $actif = (int) $publication['actif'] === 1 ? 0 : 1;

        $donnees = array_intersect_key($publication, array_flip([
            'titre', 'description', 'type', 'lien_url', 'fichier_url', 'fichier_nom_original',
            'fichier_mime', 'fichier_taille', 'stockage', 'matiere_id',
        ])) + ['actif' => $actif];
        Publication::modifier($this->categorie, (int) $publication['id'], $donnees);

        Log::ajouter($actif ? 'activation' : 'desactivation', $this->categorie, (int) $publication['id'], $publication['titre']);
        flash('succes', $actif
            ? '« ' . $publication['titre'] . ' » est de nouveau visible par les étudiants.'
            : '« ' . $publication['titre'] . ' » est maintenant masquée aux étudiants.');
        rediriger($this->adresse());
    }

    private function supprimerFichier(array $publication): void
    {
        try {
            StorageFactory::pour($publication['stockage'] ?: 'local')->supprimer($publication['fichier_url']);
        } catch (Throwable $e) {
            error_log('Suppression de fichier impossible : ' . $e->getMessage());
        }
    }
}
