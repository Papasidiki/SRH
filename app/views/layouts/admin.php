<?php
/**
 * Mise en page du tableau de bord.
 * Variables : $contenu, $titre, $admin (compte connecté)
 */
$estSuper  = $admin['role'] === 'super_admin';
$page      = page_actuelle();
$categorie = param_texte('categorie');

$actif = fn (string $fichier, ?string $cat = null): string =>
    ($page === $fichier && ($cat === null || $cat === $categorie)) ? ' aria-current="page"' : '';

$menuContenus = [
    'cours'       => ['Cours en ligne', 'lecture'],
    'exercices'   => ['Exercices', 'crayon'],
    'annales'     => ['Anciens DS et annales', 'archive'],
    'competences' => ['Compétences', 'cible'],
];
$menuStructure = [
    'filieres.php'  => ['Gestion des filières', 'ecole'],
    'niveaux.php'   => ['Gestion des niveaux', 'calques'],
    'semestres.php' => ['Gestion des semestres', 'calendrier'],
    'matieres.php'  => ['Gestion des matières', 'livre'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($titre ?? 'Administration') ?> · SRH Administration</title>
    <link rel="icon" href="<?= asset('images/favicon.svg') ?>" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
    <script src="<?= asset('js/admin.js') ?>" defer></script>
</head>
<body class="page-admin">
<div class="admin">
    <aside class="barre" id="barre-laterale" aria-label="Menu d'administration">
        <div class="barre-entete">
            <a class="barre-marque" href="<?= url('admin/dashboard.php') ?>">
                <img src="<?= asset('images/logo.svg') ?>" alt="" width="36" height="36">
                <span><strong>SRH</strong><small>Administration</small></span>
            </a>
            <button class="barre-fermer" type="button" data-fermer-menu aria-label="Fermer le menu"><?= icone('fermer') ?></button>
        </div>

        <nav class="barre-nav">
            <a href="<?= url('admin/dashboard.php') ?>"<?= $actif('dashboard.php') ?>><?= icone('tableau') ?> Vue d'ensemble</a>

            <?php if ($estSuper): ?>
                <p class="barre-titre">Structure</p>
                <?php foreach ($menuStructure as $fichier => [$libelle, $ic]): ?>
                    <a href="<?= url('admin/' . $fichier) ?>"<?= $actif($fichier) ?>><?= icone($ic) ?> <?= e($libelle) ?></a>
                <?php endforeach; ?>
            <?php endif; ?>

            <p class="barre-titre">Contenus pédagogiques</p>
            <?php foreach ($menuContenus as $code => [$libelle, $ic]): ?>
                <a href="<?= url('admin/ressources.php?categorie=' . $code) ?>"<?= $actif('ressources.php', $code) ?>><?= icone($ic) ?> <?= e($libelle) ?></a>
            <?php endforeach; ?>

            <?php if ($estSuper): ?>
                <p class="barre-titre">Comptes</p>
                <a href="<?= url('admin/administrateurs.php') ?>"<?= $actif('administrateurs.php') ?>><?= icone('utilisateurs') ?> Gestion des administrateurs</a>
            <?php endif; ?>

            <p class="barre-titre">Mon compte</p>
            <a href="<?= url('admin/profil.php') ?>"<?= $actif('profil.php') ?>><?= icone('utilisateur') ?> Mon profil</a>
            <a href="<?= url() ?>" target="_blank" rel="noopener"><?= icone('externe') ?> Voir le site</a>
            <form method="post" action="<?= url('admin/logout.php') ?>">
                <?= csrf_champ() ?>
                <button type="submit" class="barre-deconnexion"><?= icone('deconnexion') ?> Déconnexion</button>
            </form>
        </nav>
    </aside>
    <div class="barre-voile" data-fermer-menu></div>

    <div class="admin-principal">
        <header class="haut">
            <button class="haut-menu" type="button" data-ouvrir-menu aria-controls="barre-laterale" aria-label="Ouvrir le menu"><?= icone('menu') ?></button>
            <h1 class="haut-titre"><?= e($titre ?? '') ?></h1>
            <div class="haut-compte">
                <span class="avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($admin['prenom'], 0, 1) . mb_substr($admin['nom'], 0, 1))) ?></span>
                <span class="haut-compte-texte">
                    <strong><?= e($admin['prenom'] . ' ' . $admin['nom']) ?></strong>
                    <small><?= e(libelle_role($admin['role'])) ?></small>
                </span>
            </div>
        </header>

        <main class="admin-contenu" id="contenu">
            <?= partial('flashs') ?>
            <?= $contenu ?>
        </main>
    </div>
</div>
</body>
</html>
