<?php
/** Toutes les ressources. Variables : $categories, $filieres, $categorie, $filiereId, $resultat */
?>
<section class="page-entete">
    <div class="conteneur">
        <?= partial('fil_ariane', ['elements' => [['Ressources', null]]]) ?>
        <div class="page-entete-titre">
            <span class="carte-icone carte-icone-clair"><?= icone('dossier') ?></span>
            <div>
                <p class="page-surtitre">Bibliothèque</p>
                <h1>Toutes les ressources</h1>
                <p class="page-description">Les dernières ressources publiées, toutes filières confondues.</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="conteneur">
        <form class="barre-filtres" method="get" action="<?= url('ressources.php') ?>">
            <div class="champ">
                <label for="f-categorie">Catégorie</label>
                <select id="f-categorie" name="categorie" data-soumission-auto>
                    <option value="">Toutes les catégories</option>
                    <?php foreach ($categories as $code => $c): ?>
                        <option value="<?= e($code) ?>"<?= $categorie === $code ? ' selected' : '' ?>><?= e($c['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="champ">
                <label for="f-filiere">Filière</label>
                <select id="f-filiere" name="filiere" data-soumission-auto>
                    <option value="">Toutes les filières</option>
                    <?php foreach ($filieres as $f): ?>
                        <option value="<?= (int) $f['id'] ?>"<?= $filiereId === (int) $f['id'] ? ' selected' : '' ?>><?= e($f['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <noscript><button class="btn btn-primaire" type="submit">Filtrer</button></noscript>
        </form>

        <p class="resultats-nombre"><?= e(pluriel($resultat['total'], 'ressource', 'ressources')) ?></p>

        <?php if (!$resultat['elements']): ?>
            <div class="etat-vide">
                <?= icone('dossier', 'icone icone-xl') ?>
                <p>Aucune ressource n'a encore été publiée<?= ($categorie || $filiereId) ? ' avec ces filtres' : '' ?>.</p>
                <a class="btn btn-secondaire" href="<?= url() ?>#filieres">Parcourir les filières</a>
            </div>
        <?php else: ?>
            <div class="liste-ressources">
                <?php foreach ($resultat['elements'] as $publication): ?>
                    <?= partial('carte_publication', ['p' => $publication, 'categories' => $categories, 'afficherMatiere' => true]) ?>
                <?php endforeach; ?>
            </div>
            <?= partial('pagination', ['resultat' => $resultat, 'parametres' => ['categorie' => $categorie, 'filiere' => $filiereId]]) ?>
        <?php endif; ?>
    </div>
</section>
