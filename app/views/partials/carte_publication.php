<?php
/**
 * Carte d'une ressource (cours, exercice, annale, compétence).
 * Variables : $p (publication), $categories, $afficherMatiere (bool, optionnel)
 */
$afficherMatiere = $afficherMatiere ?? false;
$categorie  = $categories[$p['categorie']] ?? ['nom' => '', 'icone' => 'fichier'];
$extension  = extension_fichier($p['fichier_nom_original']);
$lienFichier = url('telecharger.php?source=' . $p['source'] . '&id=' . $p['id']);
$videoId    = $p['type'] === 'youtube' ? youtube_id($p['lien_url']) : null;
$iconeType  = ['fichier' => 'fichier', 'youtube' => 'youtube', 'lien' => 'lien'][$p['type']] ?? 'fichier';
?>
<article class="ressource cat-<?= e($p['categorie']) ?>" id="publication-<?= e($p['source'] . '-' . $p['id']) ?>" data-categorie="<?= e($p['categorie']) ?>">
    <?php if ($videoId): ?>
        <a class="ressource-miniature" href="<?= e($p['lien_url']) ?>" target="_blank" rel="noopener noreferrer" tabindex="-1" aria-hidden="true">
            <img src="https://i.ytimg.com/vi/<?= e($videoId) ?>/mqdefault.jpg" alt="" loading="lazy" width="320" height="180">
            <span class="ressource-lecture"><?= icone('lecture') ?></span>
        </a>
    <?php endif; ?>

    <div class="ressource-corps">
        <div class="ressource-entete">
            <span class="ressource-icone"><?= icone($iconeType) ?></span>
            <div class="ressource-badges">
                <span class="badge badge-<?= e($p['categorie']) ?>"><?= e($categorie['nom']) ?></span>
                <span class="badge badge-neutre"><?= e(libelle_type($p['type'], $p['fichier_nom_original'])) ?></span>
            </div>
        </div>

        <h3 class="ressource-titre"><?= e($p['titre']) ?></h3>

        <?php if ($afficherMatiere): ?>
            <p class="ressource-matiere">
                <?= icone('livre') ?>
                <a href="<?= url('matiere.php?id=' . $p['matiere_id']) ?>"><?= e($p['matiere_nom']) ?></a>
                <span>· <?= e($p['filiere_nom'] . ' · ' . $p['niveau_nom'] . ' · ' . $p['semestre_nom']) ?></span>
            </p>
        <?php endif; ?>

        <?php if (!empty($p['description'])): ?>
            <p class="ressource-description"><?= nl2br(e($p['description'])) ?></p>
        <?php endif; ?>

        <div class="ressource-pied">
            <span class="ressource-meta">
                <?= icone('calendrier') ?> Publié le <?= e(date_fr($p['date_creation'])) ?>
                <?php if ($p['type'] === 'fichier' && $p['fichier_taille']): ?>
                    · <?= e(taille_lisible((int) $p['fichier_taille'])) ?>
                <?php endif; ?>
            </span>

            <div class="ressource-actions">
                <?php if ($p['type'] === 'fichier'): ?>
                    <?php if ($extension === 'pdf'): ?>
                        <a class="btn btn-secondaire btn-sm" href="<?= e($lienFichier . '&mode=voir') ?>" target="_blank" rel="noopener"><?= icone('oeil') ?> Consulter</a>
                    <?php endif; ?>
                    <a class="btn btn-primaire btn-sm" href="<?= e($lienFichier) ?>"><?= icone('telecharger') ?> Télécharger</a>
                <?php elseif ($p['type'] === 'youtube'): ?>
                    <a class="btn btn-primaire btn-sm" href="<?= e($p['lien_url']) ?>" target="_blank" rel="noopener noreferrer"><?= icone('lecture') ?> Consulter</a>
                <?php else: ?>
                    <a class="btn btn-primaire btn-sm" href="<?= e($p['lien_url']) ?>" target="_blank" rel="noopener noreferrer"><?= icone('externe') ?> Ouvrir</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</article>
