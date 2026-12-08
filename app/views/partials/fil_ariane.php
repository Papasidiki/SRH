<?php
/**
 * Fil d'Ariane : Accueil › Filière › Niveau › ...
 * $elements = [['Libellé', 'adresse ou null'], ...]
 */
?>
<nav class="fil-ariane" aria-label="Fil d'Ariane">
    <ol>
        <li><a href="<?= url() ?>"><?= icone('accueil') ?><span class="visuellement-cache">Accueil</span></a></li>
        <?php foreach ($elements as [$libelle, $lien]): ?>
            <li>
                <?= icone('chevron', 'icone fil-separateur') ?>
                <?php if ($lien): ?>
                    <a href="<?= e($lien) ?>"><?= e($libelle) ?></a>
                <?php else: ?>
                    <span aria-current="page"><?= e($libelle) ?></span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
</nav>
