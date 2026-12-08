<?php
/** Messages de confirmation / d'erreur affichés après une action. */
$icones = ['succes' => 'valider', 'erreur' => 'alerte', 'info' => 'info'];
foreach (flashs() as $flash): ?>
    <div class="alerte alerte-<?= e($flash['type']) ?>" role="<?= $flash['type'] === 'erreur' ? 'alert' : 'status' ?>">
        <?= icone($icones[$flash['type']] ?? 'info') ?>
        <span><?= e($flash['message']) ?></span>
    </div>
<?php endforeach; ?>
