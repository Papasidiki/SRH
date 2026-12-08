<?php /** Choix du niveau. Variables : $filiere, $niveaux */ ?>
<section class="page-entete">
    <div class="conteneur">
        <?= partial('fil_ariane', ['elements' => [[$filiere['nom'], null]]]) ?>
        <div class="page-entete-titre">
            <span class="carte-icone carte-icone-clair"><?= icone($filiere['icone']) ?></span>
            <div>
                <p class="page-surtitre">Filière</p>
                <h1><?= e($filiere['nom']) ?></h1>
                <?php if ($filiere['description']): ?>
                    <p class="page-description"><?= e($filiere['description']) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="conteneur">
        <div class="section-entete section-entete-gauche">
            <h2>Choisissez votre niveau</h2>
        </div>

        <?php if (!$niveaux): ?>
            <div class="etat-vide">
                <?= icone('calques', 'icone icone-xl') ?>
                <p>Aucun niveau n'est encore disponible pour cette filière.</p>
                <a class="btn btn-secondaire" href="<?= url() ?>"><?= icone('retour') ?> Retour aux filières</a>
            </div>
        <?php else: ?>
            <div class="grille grille-4">
                <?php foreach ($niveaux as $niveau): ?>
                    <a class="carte carte-choix apparition" href="<?= url('niveau.php?id=' . $niveau['id']) ?>">
                        <span class="carte-choix-titre"><?= e($niveau['nom']) ?></span>
                        <span class="carte-choix-info"><?= e(pluriel((int) $niveau['nb_semestres'], 'semestre', 'semestres')) ?></span>
                        <span class="carte-choix-fleche"><?= icone('fleche') ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
