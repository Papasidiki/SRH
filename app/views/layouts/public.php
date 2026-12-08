<?php
/**
 * Mise en page de l'espace étudiant.
 * Variables : $contenu (HTML de la page), $titre (optionnel), $navActive (optionnel)
 */
$navActive = $navActive ?? '';
$liens = [
    'accueil'    => ['Accueil', url()],
    'apropos'    => ['À propos', url('a-propos.php')],
    'ressources' => ['Ressources', url('ressources.php')],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= !empty($titre) ? e($titre) . ' · SRH' : 'SRH · Student Resource Hub' ?></title>
    <meta name="description" content="<?= e(config('app.slogan')) ?>">
    <link rel="icon" href="<?= asset('images/favicon.svg') ?>" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <script src="<?= asset('js/app.js') ?>" defer></script>
</head>
<body>
<a class="lien-evitement" href="#contenu">Aller au contenu</a>

<header class="entete">
    <div class="conteneur entete-interieur">
        <a class="marque" href="<?= url() ?>" aria-label="SRH, retour à l'accueil">
            <img class="marque-logo" src="<?= asset('images/logo.svg') ?>" alt="" width="40" height="40">
            <span class="marque-texte">
                <strong>SRH</strong>
                <small>Student Resource Hub</small>
            </span>
        </a>

        <button class="nav-bascule" type="button" aria-expanded="false" aria-controls="nav-principale" aria-label="Ouvrir le menu">
            <?= icone('menu') ?>
        </button>

        <nav id="nav-principale" class="nav" aria-label="Navigation principale">
            <?php foreach ($liens as $cle => [$libelle, $lien]): ?>
                <a href="<?= e($lien) ?>" class="nav-lien"<?= $navActive === $cle ? ' aria-current="page"' : '' ?>><?= e($libelle) ?></a>
            <?php endforeach; ?>
            <a href="<?= url('admin/') ?>" class="btn btn-clair btn-sm nav-admin">
                <?= icone('bouclier') ?> Administrateur
            </a>
        </nav>
    </div>
</header>

<main id="contenu">
    <?= $contenu ?>
</main>

<footer class="pied">
    <div class="conteneur pied-interieur">
        <div class="pied-marque">
            <img src="<?= asset('images/logo.svg') ?>" alt="" width="36" height="36">
            <div>
                <strong>SRH · Student Resource Hub</strong>
                <p><?= e(config('app.slogan')) ?></p>
            </div>
        </div>
        <nav class="pied-liens" aria-label="Liens de bas de page">
            <a href="<?= url() ?>">Accueil</a>
            <a href="<?= url('ressources.php') ?>">Ressources</a>
            <a href="<?= url('recherche.php') ?>">Recherche</a>
            <a href="<?= url('a-propos.php') ?>">À propos</a>
        </nav>
    </div>
    <div class="conteneur pied-copyright">
        © <?= date('Y') ?> SRH · Student Resource Hub. Tous droits réservés.
    </div>
</footer>
</body>
</html>
