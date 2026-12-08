<?php /** Choix du semestre. Variables : $niveau, $semestres */ ?>
<section class="page-entete">
    <div class="conteneur">
        <?= partial('fil_ariane', ['elements' => [
            [$niveau['filiere_nom'], url('filiere.php?id=' . $niveau['filiere_id'])],
            [$niveau['nom'], null],
        ]]) ?>
        <div class="page-entete-titre">
            <span class="carte-icone carte-icone-clair"><?= icone('calques') ?></span>
            <div>
                <p class="page-surtitre"><?= e($niveau['filiere_nom']) ?></p>
                <h1><?= e($niveau['nom']) ?></h1>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="conteneur">
        <div class="section-entete section-entete-gauche">
            <h2>Choisissez votre semestre</h2>
        </div>

        <?php if (!$semestres): ?>
            <div class="etat-vide">
                <?= icone('calendrier', 'icone icone-xl') ?>
                <p>Aucun semestre n'est encore disponible pour ce niveau.</p>
                <a class="btn btn-secondaire" href="<?= url('filiere.php?id=' . $niveau['filiere_id']) ?>"><?= icone('retour') ?> Retour aux niveaux</a>
            </div>
        <?php else: ?>
            <div class="grille grille-2">
                <?php foreach ($semestres as $semestre): ?>
                    <a class="carte carte-choix carte-choix-large apparition" href="<?= url('semestre.php?id=' . $semestre['id']) ?>">
                        <span class="carte-icone"><?= icone('calendrier') ?></span>
                        <span class="carte-choix-titre"><?= e($semestre['nom']) ?></span>
                        <span class="carte-choix-info"><?= e(pluriel((int) $semestre['nb_matieres'], 'matière', 'matières')) ?></span>
                        <span class="carte-choix-fleche"><?= icone('fleche') ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
