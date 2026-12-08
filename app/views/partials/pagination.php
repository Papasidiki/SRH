<?php
/**
 * Pagination. Variables : $resultat (page, pages), $parametres (filtres à conserver dans l'adresse)
 */
if ($resultat['pages'] <= 1) {
    return;
}
$lien = fn (int $page): string => '?' . http_build_query(array_filter($parametres + ['page' => $page], fn ($v) => $v !== null && $v !== ''));
?>
<nav class="pagination" aria-label="Pagination">
    <?php if ($resultat['page'] > 1): ?>
        <a class="btn btn-secondaire btn-sm" href="<?= e($lien($resultat['page'] - 1)) ?>"><?= icone('retour') ?> Précédent</a>
    <?php endif; ?>
    <span class="pagination-info">Page <?= (int) $resultat['page'] ?> sur <?= (int) $resultat['pages'] ?></span>
    <?php if ($resultat['page'] < $resultat['pages']): ?>
        <a class="btn btn-secondaire btn-sm" href="<?= e($lien($resultat['page'] + 1)) ?>">Suivant <?= icone('fleche') ?></a>
    <?php endif; ?>
</nav>
