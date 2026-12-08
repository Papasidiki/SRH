<?php
/** Résultats de recherche. Variables : $q, $assezLong, $matieres, $publications, $categories */
$total = count($matieres) + count($publications);
?>
<section class="page-entete">
    <div class="conteneur">
        <?= partial('fil_ariane', ['elements' => [['Recherche', null]]]) ?>
        <h1>Rechercher</h1>
        <form class="recherche recherche-page" action="<?= url('recherche.php') ?>" method="get" role="search" data-recherche-instantanee="<?= url('recherche.php') ?>">
            <label for="recherche-page" class="visuellement-cache">Rechercher</label>
            <span class="recherche-icone"><?= icone('recherche') ?></span>
            <input id="recherche-page" type="search" name="q" value="<?= e($q) ?>" placeholder="Matière, cours, exercice, ancien DS, compétence…"
                   autocomplete="off" maxlength="100" aria-autocomplete="list" aria-controls="suggestions-page">
            <button type="submit" class="btn btn-primaire">Rechercher</button>
            <div class="suggestions" id="suggestions-page" role="listbox" hidden></div>
        </form>
    </div>
</section>

<section class="section">
    <div class="conteneur">
        <?php if ($q === ''): ?>
            <div class="etat-vide">
                <?= icone('recherche', 'icone icone-xl') ?>
                <p>Saisissez le nom d'une matière, d'un cours, d'un exercice, d'un ancien DS ou d'une compétence.</p>
            </div>
        <?php elseif (!$assezLong): ?>
            <div class="etat-vide">
                <?= icone('info', 'icone icone-xl') ?>
                <p>Saisissez au moins 2 caractères.</p>
            </div>
        <?php elseif ($total === 0): ?>
            <div class="etat-vide">
                <?= icone('recherche', 'icone icone-xl') ?>
                <p>Aucun résultat pour « <?= e($q) ?> ».<br>Essayez un autre mot-clé ou parcourez les filières.</p>
                <a class="btn btn-secondaire" href="<?= url() ?>#filieres">Parcourir les filières</a>
            </div>
        <?php else: ?>
            <p class="resultats-nombre"><?= e(pluriel($total, 'résultat', 'résultats')) ?> pour « <?= e($q) ?> »</p>

            <?php if ($matieres): ?>
                <h2 class="titre-groupe"><?= icone('livre') ?> Matières <span class="filtre-nombre"><?= count($matieres) ?></span></h2>
                <div class="liste-resultats">
                    <?php foreach ($matieres as $m): ?>
                        <a class="resultat" href="<?= url('matiere.php?id=' . $m['id']) ?>">
                            <span class="resultat-icone"><?= icone('livre') ?></span>
                            <span class="resultat-texte">
                                <strong><?= e($m['nom']) ?></strong>
                                <small><?= e($m['filiere_nom'] . ' · ' . $m['niveau_nom'] . ' · ' . $m['semestre_nom']) ?></small>
                            </span>
                            <span class="badge badge-neutre">Matière</span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($publications): ?>
                <h2 class="titre-groupe"><?= icone('dossier') ?> Ressources <span class="filtre-nombre"><?= count($publications) ?></span></h2>
                <div class="liste-ressources">
                    <?php foreach ($publications as $publication): ?>
                        <?= partial('carte_publication', ['p' => $publication, 'categories' => $categories, 'afficherMatiere' => true]) ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>
