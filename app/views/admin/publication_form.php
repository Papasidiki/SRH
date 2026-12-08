<?php
/**
 * Formulaire d'ajout / modification d'une ressource.
 * Variables : $categorie, $infosCategorie, $publication (null = ajout), $erreurs, $saisie, $matieres, $filieres, $tailleMaxMo
 */
$modeEdition = $publication !== null;
$type        = $saisie['type'] ?? 'fichier';
$url         = $saisie['url'] ?? ($saisie['lien_url'] ?? '');
$base        = url('admin/ressources.php?categorie=' . $categorie);
$aideType = [
    'fichier' => 'Document PDF, Word ou PowerPoint (max. ' . $tailleMaxMo . ' Mo)',
    'youtube' => 'Lien d\'une vidéo ou d\'une playlist YouTube',
    'lien'    => 'Site web, cours en ligne, plateforme externe…',
];

// Matières regroupées par "Filière · Niveau · Semestre" pour la liste déroulante
$groupes = [];
foreach ($matieres as $m) {
    $groupes[$m['filiere_nom'] . ' · ' . $m['niveau_nom'] . ' · ' . $m['semestre_nom']][] = $m;
}
?>
<a class="lien-retour" href="<?= e($base) ?>"><?= icone('retour') ?> Retour à la liste</a>

<?php if ($erreurs): ?>
    <div class="alerte alerte-erreur" role="alert"><?= icone('alerte') ?><span>La ressource n'a pas été enregistrée. Corrigez les champs indiqués.</span></div>
<?php endif; ?>

<?php if (!$matieres): ?>
    <div class="alerte alerte-info"><?= icone('info') ?><span>Aucune matière n'existe encore. Le super administrateur doit créer les matières (menu « Gestion des matières ») avant de pouvoir publier.</span></div>
<?php endif; ?>

<form class="panneau formulaire-publication" method="post" action="<?= e($base) ?>" enctype="multipart/form-data" novalidate data-formulaire-publication>
    <?= csrf_champ() ?>
    <input type="hidden" name="action" value="enregistrer">
    <?php if ($modeEdition): ?><input type="hidden" name="id" value="<?= (int) $publication['id'] ?>"><?php endif; ?>

    <div class="titre-categorie cat-<?= e($categorie) ?>">
        <span class="carte-icone"><?= icone($infosCategorie['icone']) ?></span>
        <div>
            <h2 class="panneau-titre"><?= $modeEdition ? 'Modifier' : 'Nouvelle ressource' ?> · <?= e($infosCategorie['nom']) ?></h2>
            <p class="cellule-aide"><?= e($infosCategorie['description']) ?></p>
        </div>
    </div>

    <fieldset class="etape-form">
        <legend><span class="etape-numero">1</span> Où publier ?</legend>
        <div class="champs-ligne champs-ligne-3" data-filtres-matiere>
            <div class="champ">
                <label for="f-filiere">Filière</label>
                <select id="f-filiere" data-filtre-niveau="filiere">
                    <option value="">Toutes</option>
                    <?php foreach ($filieres as $f): ?><option value="<?= e($f['nom']) ?>"><?= e($f['nom']) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="champ">
                <label for="f-niveau">Niveau</label>
                <select id="f-niveau" data-filtre-niveau="niveau"><option value="">Tous</option></select>
            </div>
            <div class="champ">
                <label for="f-semestre">Semestre</label>
                <select id="f-semestre" data-filtre-niveau="semestre"><option value="">Tous</option></select>
            </div>
        </div>
        <div class="champ">
            <label for="matiere_id">Matière <span class="requis">*</span></label>
            <select id="matiere_id" name="matiere_id" required<?= aria_invalide($erreurs, 'matiere_id') ?>>
                <option value="">— Choisir la matière —</option>
                <?php foreach ($groupes as $groupe => $liste): ?>
                    <optgroup label="<?= e($groupe) ?>">
                        <?php foreach ($liste as $m): ?>
                            <option value="<?= (int) $m['id'] ?>"
                                    data-filiere="<?= e($m['filiere_nom']) ?>" data-niveau="<?= e($m['niveau_nom']) ?>" data-semestre="<?= e($m['semestre_nom']) ?>"
                                    <?= selectionne($saisie['matiere_id'] ?? '', $m['id']) ?>><?= e($m['nom']) ?></option>
                        <?php endforeach; ?>
                    </optgroup>
                <?php endforeach; ?>
            </select>
            <p class="champ-aide">Utilisez les listes Filière / Niveau / Semestre pour réduire le choix.</p>
            <?= erreur_champ($erreurs, 'matiere_id') ?>
        </div>
    </fieldset>

    <fieldset class="etape-form">
        <legend><span class="etape-numero">2</span> Description</legend>
        <div class="champ">
            <label for="titre">Titre <span class="requis">*</span></label>
            <input id="titre" name="titre" required maxlength="200" value="<?= e($saisie['titre'] ?? '') ?>"<?= aria_invalide($erreurs, 'titre') ?>>
            <?= erreur_champ($erreurs, 'titre') ?>
        </div>
        <div class="champ">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4" maxlength="5000" placeholder="Contenu, chapitres concernés, année, corrigé disponible…"<?= aria_invalide($erreurs, 'description') ?>><?= e($saisie['description'] ?? '') ?></textarea>
            <?= erreur_champ($erreurs, 'description') ?>
        </div>
    </fieldset>

    <fieldset class="etape-form">
        <legend><span class="etape-numero">3</span> Contenu</legend>
        <div class="choix-type" role="radiogroup" aria-label="Type de contenu">
            <?php foreach (['fichier' => ['Document', 'fichier'], 'youtube' => ['Vidéo YouTube', 'youtube'], 'lien' => ['Lien externe', 'lien']] as $code => [$libelle, $ic]): ?>
                <label class="choix-type-option">
                    <input type="radio" name="type" value="<?= $code ?>"<?= $type === $code ? ' checked' : '' ?> data-choix-type>
                    <span><?= icone($ic) ?><strong><?= $libelle ?></strong><small><?= e($aideType[$code]) ?></small></span>
                </label>
            <?php endforeach; ?>
        </div>
        <?= erreur_champ($erreurs, 'type') ?>

        <div class="champ" data-type-bloc="fichier"<?= $type !== 'fichier' ? ' hidden' : '' ?>>
            <label for="fichier">Fichier<?= $modeEdition && $publication['type'] === 'fichier' ? ' (laisser vide pour conserver l\'actuel)' : ' <span class="requis">*</span>' ?></label>
            <?php if ($modeEdition && $publication['type'] === 'fichier' && $publication['fichier_nom_original']): ?>
                <p class="fichier-actuel"><?= icone('fichier') ?> Fichier actuel : <strong><?= e($publication['fichier_nom_original']) ?></strong> (<?= e(taille_lisible((int) $publication['fichier_taille'])) ?>)</p>
            <?php endif; ?>
            <label class="zone-depot" for="fichier">
                <?= icone('envoyer', 'icone icone-lg') ?>
                <span data-nom-fichier>Cliquez pour choisir un fichier ou glissez-le ici</span>
                <small>PDF, DOC, DOCX, PPT, PPTX · <?= (int) $tailleMaxMo ?> Mo maximum</small>
            </label>
            <input id="fichier" name="fichier" type="file" class="fichier-cache" accept=".pdf,.doc,.docx,.ppt,.pptx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation"
                   data-taille-max="<?= (int) $tailleMaxMo * 1048576 ?>"<?= aria_invalide($erreurs, 'fichier') ?>>
            <?= erreur_champ($erreurs, 'fichier') ?>
        </div>

        <div class="champ" data-type-bloc="lien"<?= $type === 'fichier' ? ' hidden' : '' ?>>
            <label for="url">Adresse du lien <span class="requis">*</span></label>
            <input id="url" name="url" type="url" maxlength="500" placeholder="https://" value="<?= e($url) ?>"<?= aria_invalide($erreurs, 'url') ?>>
            <?= erreur_champ($erreurs, 'url') ?>
        </div>
    </fieldset>

    <div class="champ champ-case">
        <label><input type="checkbox" name="actif" value="1"<?= !empty($saisie['actif']) ? ' checked' : '' ?>> <strong>Publier immédiatement</strong> (visible par les étudiants)</label>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primaire" data-bouton-envoi><?= icone('valider') ?> <?= $modeEdition ? 'Enregistrer les modifications' : 'Publier la ressource' ?></button>
        <a class="btn btn-secondaire" href="<?= e($base) ?>">Annuler</a>
    </div>
</form>
