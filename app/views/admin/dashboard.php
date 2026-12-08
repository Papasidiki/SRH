<?php
/** Tableau de bord. Variables : $stats, $parCategorie, $categories, $dernieres, $activites, $admin */
$estSuper = $admin['role'] === 'super_admin';
$cartes = [
    ['Filières', $stats['filieres'], 'ecole', 'filieres.php'],
    ['Niveaux', $stats['niveaux'], 'calques', 'niveaux.php'],
    ['Matières', $stats['matieres'], 'livre', 'matieres.php'],
    ['Ressources', $stats['ressources'], 'dossier', null],
    ['Administrateurs actifs', $stats['administrateurs'], 'utilisateurs', 'administrateurs.php'],
];
?>
<p class="bienvenue">Bonjour <?= e($admin['prenom']) ?>, voici l'état de la plateforme.</p>

<section class="stats" aria-label="Statistiques">
    <?php foreach ($cartes as [$libelle, $valeur, $ic, $lien]): ?>
        <?php $balise = ($lien && $estSuper) ? 'a' : 'div'; ?>
        <<?= $balise ?> class="stat"<?= $balise === 'a' ? ' href="' . url('admin/' . $lien) . '"' : '' ?>>
            <span class="stat-icone"><?= icone($ic) ?></span>
            <span class="stat-valeur"><?= (int) $valeur ?></span>
            <span class="stat-libelle"><?= e($libelle) ?></span>
        </<?= $balise ?>>
    <?php endforeach; ?>
</section>

<section class="panneau">
    <h2 class="panneau-titre"><?= icone('plus') ?> Actions rapides</h2>
    <div class="actions-rapides">
        <?php foreach ($categories as $code => $categorie): ?>
            <a class="action-rapide cat-<?= e($code) ?>" href="<?= url('admin/ressources.php?categorie=' . $code . '&nouveau=1') ?>">
                <span class="carte-icone"><?= icone($categorie['icone']) ?></span>
                <span><strong>Ajouter</strong><small><?= e($categorie['nom']) ?></small></span>
                <span class="action-rapide-compte"><?= (int) ($parCategorie[$code] ?? 0) ?></span>
            </a>
        <?php endforeach; ?>
        <?php if ($estSuper): ?>
            <a class="action-rapide" href="<?= url('admin/matieres.php') ?>">
                <span class="carte-icone"><?= icone('livre') ?></span>
                <span><strong>Ajouter</strong><small>Une matière</small></span>
            </a>
            <a class="action-rapide" href="<?= url('admin/administrateurs.php?nouveau=1') ?>">
                <span class="carte-icone"><?= icone('utilisateur') ?></span>
                <span><strong>Créer</strong><small>Un administrateur</small></span>
            </a>
        <?php endif; ?>
    </div>
</section>

<div class="colonnes">
    <section class="panneau">
        <h2 class="panneau-titre"><?= icone('dossier') ?> Dernières publications</h2>
        <?php if (!$dernieres): ?>
            <p class="panneau-vide">Aucune ressource publiée pour le moment. Utilisez les actions rapides ci-dessus pour publier la première.</p>
        <?php else: ?>
            <ul class="liste-simple">
                <?php foreach ($dernieres as $p): ?>
                    <li>
                        <span class="liste-icone cat-<?= e($p['categorie']) ?>"><?= icone($categories[$p['categorie']]['icone'] ?? 'fichier') ?></span>
                        <span class="liste-texte">
                            <a href="<?= url('admin/ressources.php?categorie=' . $p['categorie'] . '&modifier=' . $p['id']) ?>"><?= e($p['titre']) ?></a>
                            <small><?= e($p['matiere_nom']) ?> · <?= e(date_fr($p['date_creation'])) ?><?= $p['auteur'] ? ' · ' . e($p['auteur']) : '' ?></small>
                        </span>
                        <?php if (!(int) $p['actif']): ?><span class="badge badge-neutre">Masquée</span><?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="panneau">
        <h2 class="panneau-titre"><?= icone('activite') ?> Activités récentes</h2>
        <?php if (!$activites): ?>
            <p class="panneau-vide">Aucune activité enregistrée.</p>
        <?php else: ?>
            <ul class="liste-simple">
                <?php foreach ($activites as $log): ?>
                    <li>
                        <span class="liste-icone"><?= icone('horloge') ?></span>
                        <span class="liste-texte">
                            <span><strong><?= e($log['admin_nom'] ?? 'Système') ?></strong> <?= e(Log::libelle($log)) ?></span>
                            <small><?= e(date_heure_fr($log['date_action'])) ?></small>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</div>
