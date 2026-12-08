<?php
/**
 * Mise en page simple et centrée : connexion et installation.
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($titre ?? 'Administration') ?> · SRH</title>
    <link rel="icon" href="<?= asset('images/favicon.svg') ?>" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
    <script src="<?= asset('js/admin.js') ?>" defer></script>
</head>
<body class="page-auth">
<main class="auth">
    <a class="auth-marque" href="<?= url() ?>">
        <img src="<?= asset('images/logo.svg') ?>" alt="" width="48" height="48">
        <span><strong>SRH</strong><small>Student Resource Hub</small></span>
    </a>
    <?= partial('flashs') ?>
    <?= $contenu ?>
    <a class="auth-retour" href="<?= url() ?>"><?= icone('retour') ?> Retour au site</a>
</main>
</body>
</html>
