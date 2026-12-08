<?php /** Matières d'un semestre. Variables : $semestre, $matieres */ ?>
<section class="page-entete">
    <div class="conteneur">
        <?= partial('fil_ariane', ['elements' => [
            [$semestre['filiere_nom'], url('filiere.php?id=' . $semestre['filiere_id'])],
            [$semestre['niveau_nom'], url('niveau.php?id=' . $semestre['niveau_id'])],
            [$semestre['nom'], null],
        ]]) ?>
        <div class="page-entete-titre">
            <span class="carte-icone carte-icone-clair"><?= icone('calendrier') ?></span>
            <div>
                <p class="page-surtitre"><?= e($semestre['filiere_nom'] . ' · ' . $semestre['niveau_nom']) ?></p>
                <h1><?= e($semestre['nom']) ?></h1>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="conteneur">
        <div class="section-entete section-entete-gauche">
            <h2>Matières du semestre</h2>
            <?php if ($matieres): ?>
                <p><?= e(pluriel(count($matieres), 'matière disponible', 'matières disponibles')) ?></p>
            <?php endif; ?>
        </div>

        <?php if (!$matieres): ?>
            <div class="etat-vide">
                <?= icone('livre', 'icone icone-xl') ?>
                <p>Les matières de ce semestre n'ont pas encore été publiées.<br>Revenez bientôt !</p>
                <a class="btn btn-secondaire" href="<?= url('niveau.php?id=' . $semestre['niveau_id']) ?>"><?= icone('retour') ?> Retour aux semestres</a>
            </div>
        <?php else: ?>
            <div class="grille grille-3">
                <?php foreach ($matieres as $matiere): ?>
                    <article class="carte carte-matiere apparition">
                        <span class="carte-icone"><?= icone('livre') ?></span>
                        <h3><?= e($matiere['nom']) ?></h3>
                        <p><?= e(tronquer($matiere['description'] ?: 'Ressources de la matière ' . $matiere['nom'] . '.', 160)) ?></p>
                        <div class="carte-pied">
                            <span class="carte-compteur"><?= icone('dossier') ?> <?= e(pluriel((int) $matiere['nb_ressources'], 'ressource', 'ressources')) ?></span>
                            <a class="btn btn-primaire btn-sm" href="<?= url('matiere.php?id=' . $matiere['id']) ?>">Consulter <?= icone('fleche') ?></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
