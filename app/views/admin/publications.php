<?php
/** Liste des ressources d'une catégorie. Variables : $categorie, $infosCategorie, $filtres, $resultat, $matieres */
$base = url('admin/ressources.php?categorie=' . $categorie);
?>
<div class="panneau">
    <div class="panneau-entete">
        <div class="titre-categorie cat-<?= e($categorie) ?>">
            <span class="carte-icone"><?= icone($infosCategorie['icone']) ?></span>
            <div>
                <h2 class="panneau-titre"><?= e($infosCategorie['nom']) ?> <span class="filtre-nombre"><?= (int) $resultat['total'] ?></span></h2>
                <p class="cellule-aide"><?= e($infosCategorie['description']) ?></p>
            </div>
        </div>
        <a class="btn btn-primaire" href="<?= e($base . '&nouveau=1') ?>"><?= icone('plus') ?> Ajouter</a>
    </div>

    <form method="get" class="barre-filtres barre-filtres-admin">
        <input type="hidden" name="categorie" value="<?= e($categorie) ?>">
        <div class="champ">
            <label for="q">Rechercher</label>
            <input id="q" type="search" name="q" value="<?= e($filtres['q']) ?>" placeholder="Titre, description, matière…" maxlength="100">
        </div>
        <div class="champ">
            <label for="matiere">Matière</label>
            <select id="matiere" name="matiere" data-soumission-auto>
                <option value="">Toutes les matières</option>
                <?php foreach ($matieres as $m): ?>
                    <option value="<?= (int) $m['id'] ?>"<?= selectionne($filtres['matiere_id'], $m['id']) ?>><?= e($m['nom'] . ' — ' . $m['filiere_nom'] . ' · ' . $m['niveau_nom'] . ' · ' . $m['semestre_nom']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-actions">
            <button class="btn btn-secondaire" type="submit"><?= icone('recherche') ?> Filtrer</button>
            <?php if ($filtres['q'] !== '' || $filtres['matiere_id']): ?>
                <a class="btn btn-lien" href="<?= e($base) ?>">Réinitialiser</a>
            <?php endif; ?>
        </div>
    </form>

    <?php if (!$matieres): ?>
        <div class="alerte alerte-info"><?= icone('info') ?><span>Aucune matière n'existe encore. Le super administrateur doit d'abord créer les matières avant de pouvoir y publier des ressources.</span></div>
    <?php endif; ?>

    <?php if (!$resultat['elements']): ?>
        <p class="panneau-vide">
            <?= ($filtres['q'] !== '' || $filtres['matiere_id']) ? 'Aucune ressource ne correspond à ces filtres.' : 'Aucune ressource publiée dans cette catégorie.' ?>
        </p>
    <?php else: ?>
        <div class="tableau-conteneur">
            <table class="tableau">
                <thead><tr><th>Titre</th><th>Matière</th><th>Type</th><th>Publication</th><th>Statut</th><th class="col-actions">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($resultat['elements'] as $p): ?>
                    <tr>
                        <td data-label="Titre">
                            <strong><?= e($p['titre']) ?></strong>
                            <?php if ($p['type'] === 'fichier'): ?>
                                <small class="cellule-aide"><?= e($p['fichier_nom_original']) ?> · <?= e(taille_lisible((int) $p['fichier_taille'])) ?></small>
                            <?php endif; ?>
                        </td>
                        <td data-label="Matière">
                            <?= e($p['matiere_nom']) ?>
                            <small class="cellule-aide"><?= e($p['filiere_nom'] . ' · ' . $p['niveau_nom'] . ' · ' . $p['semestre_nom']) ?></small>
                        </td>
                        <td data-label="Type"><span class="badge badge-neutre"><?= e(libelle_type($p['type'], $p['fichier_nom_original'])) ?></span></td>
                        <td data-label="Publication">
                            <?= e(date_fr($p['date_creation'])) ?>
                            <?php if ($p['auteur']): ?><small class="cellule-aide">par <?= e($p['auteur']) ?></small><?php endif; ?>
                        </td>
                        <td data-label="Statut"><?= $p['actif'] ? '<span class="badge badge-succes">Publiée</span>' : '<span class="badge badge-neutre">Masquée</span>' ?></td>
                        <td class="col-actions">
                            <?php if ($p['type'] === 'fichier'): ?>
                                <a class="btn btn-secondaire btn-sm" href="<?= url('telecharger.php?source=' . $p['source'] . '&id=' . $p['id'] . (extension_fichier($p['fichier_nom_original']) === 'pdf' ? '&mode=voir' : '')) ?>" target="_blank" rel="noopener" title="Voir le document"><?= icone('oeil') ?><span class="visuellement-cache">Voir</span></a>
                            <?php else: ?>
                                <a class="btn btn-secondaire btn-sm" href="<?= e($p['lien_url']) ?>" target="_blank" rel="noopener noreferrer" title="Ouvrir le lien"><?= icone('externe') ?><span class="visuellement-cache">Ouvrir</span></a>
                            <?php endif; ?>
                            <a class="btn btn-secondaire btn-sm" href="<?= e($base . '&modifier=' . $p['id']) ?>"><?= icone('modifier') ?> Modifier</a>
                            <form method="post" class="en-ligne" action="<?= e($base) ?>">
                                <?= csrf_champ() ?>
                                <input type="hidden" name="action" value="basculer">
                                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                <button class="btn btn-secondaire btn-sm" type="submit" title="<?= $p['actif'] ? 'Masquer aux étudiants' : 'Rendre visible' ?>"><?= icone('alimentation') ?><span class="visuellement-cache"><?= $p['actif'] ? 'Masquer' : 'Publier' ?></span></button>
                            </form>
                            <form method="post" class="en-ligne" action="<?= e($base) ?>" data-confirmer="Supprimer définitivement « <?= e($p['titre']) ?> » ?<?= $p['type'] === 'fichier' ? ' Le fichier sera aussi supprimé.' : '' ?>">
                                <?= csrf_champ() ?>
                                <input type="hidden" name="action" value="supprimer">
                                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                <button class="btn btn-danger btn-sm" type="submit"><?= icone('supprimer') ?><span class="visuellement-cache">Supprimer</span></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?= partial('pagination', ['resultat' => $resultat, 'parametres' => ['categorie' => $categorie, 'q' => $filtres['q'], 'matiere' => $filtres['matiere_id']]]) ?>
    <?php endif; ?>
</div>
