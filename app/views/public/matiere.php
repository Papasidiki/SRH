<?php
/**
 * Ressources d'une matière.
 * Variables : $matiere, $categories, $parCategorie, $total, $filtre
 * Le filtrage par catégorie fonctionne avec JavaScript (instantané)
 * et sans JavaScript (liens ?categorie=...).
 */
$base = url('matiere.php?id=' . $matiere['id']);
?>
<section class="page-entete">
    <div class="conteneur">
        <?= partial('fil_ariane', ['elements' => [
            [$matiere['filiere_nom'], url('filiere.php?id=' . $matiere['filiere_id'])],
            [$matiere['niveau_nom'], url('niveau.php?id=' . $matiere['niveau_id'])],
            [$matiere['semestre_nom'], url('semestre.php?id=' . $matiere['semestre_id'])],
            [$matiere['nom'], null],
        ]]) ?>
        <div class="page-entete-titre">
            <span class="carte-icone carte-icone-clair"><?= icone('livre') ?></span>
            <div>
                <p class="page-surtitre"><?= e($matiere['filiere_nom'] . ' · ' . $matiere['niveau_nom'] . ' · ' . $matiere['semestre_nom']) ?></p>
                <h1><?= e($matiere['nom']) ?></h1>
                <?php if ($matiere['description']): ?>
                    <p class="page-description"><?= nl2br(e($matiere['description'])) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="conteneur">
        <div class="filtres" role="tablist" aria-label="Filtrer par catégorie" data-filtres>
            <a class="filtre" role="tab" href="<?= e($base) ?>" data-filtre="toutes" aria-selected="<?= $filtre === 'toutes' ? 'true' : 'false' ?>">
                <?= icone('grille') ?> Toutes <span class="filtre-nombre"><?= (int) $total ?></span>
            </a>
            <?php foreach ($categories as $code => $categorie): ?>
                <a class="filtre filtre-<?= e($code) ?>" role="tab" href="<?= e($base . '&categorie=' . $code) ?>" data-filtre="<?= e($code) ?>"
                   aria-selected="<?= $filtre === $code ? 'true' : 'false' ?>">
                    <?= icone($categorie['icone']) ?> <?= e($categorie['nom']) ?>
                    <span class="filtre-nombre"><?= count($parCategorie[$code]) ?></span>
                </a>
            <?php endforeach; ?>
        </div>

        <?php foreach ($categories as $code => $categorie): ?>
            <section class="bloc-categorie cat-<?= e($code) ?>" data-bloc="<?= e($code) ?>"
                <?= ($filtre !== 'toutes' && $filtre !== $code) ? 'hidden' : '' ?>>
                <header class="bloc-categorie-entete">
                    <span class="carte-icone"><?= icone($categorie['icone']) ?></span>
                    <div>
                        <h2><?= e($categorie['nom']) ?></h2>
                        <p><?= e($categorie['description']) ?></p>
                    </div>
                </header>

                <?php if (!$parCategorie[$code]): ?>
                    <p class="bloc-vide">Aucune ressource dans cette catégorie pour le moment.</p>
                <?php else: ?>
                    <div class="liste-ressources">
                        <?php foreach ($parCategorie[$code] as $publication): ?>
                            <?= partial('carte_publication', ['p' => $publication, 'categories' => $categories]) ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>
    </div>
</section>
