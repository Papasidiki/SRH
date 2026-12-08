<?php
/** Gestion des semestres. Variables : $semestres, $niveaux, $filieres, $filtreFiliere, $edition, $erreurs */
$e = $edition ?? ['actif' => 1, 'ordre' => 1];
$modeEdition = !empty($e['id']);
?>
<div class="colonnes colonnes-form">
    <section class="panneau">
        <div class="panneau-entete">
            <h2 class="panneau-titre"><?= icone('calendrier') ?> Semestres <span class="filtre-nombre"><?= count($semestres) ?></span></h2>
            <form method="get" class="filtre-rapide">
                <label for="filtre-filiere" class="visuellement-cache">Filtrer par filière</label>
                <select id="filtre-filiere" name="filiere" data-soumission-auto>
                    <option value="">Toutes les filières</option>
                    <?php foreach ($filieres as $f): ?>
                        <option value="<?= (int) $f['id'] ?>"<?= selectionne($filtreFiliere, $f['id']) ?>><?= e($f['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>
        <?php if (!$semestres): ?>
            <p class="panneau-vide">Aucun semestre pour le moment.</p>
        <?php else: ?>
        <div class="tableau-conteneur">
            <table class="tableau">
                <thead><tr><th>Semestre</th><th>Filière · Niveau</th><th>Matières</th><th>Ordre</th><th>Statut</th><th class="col-actions">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($semestres as $s): ?>
                    <tr>
                        <td data-label="Semestre"><strong><?= e($s['nom']) ?></strong></td>
                        <td data-label="Filière · Niveau"><?= e($s['filiere_nom'] . ' · ' . $s['niveau_nom']) ?></td>
                        <td data-label="Matières"><a href="<?= url('admin/matieres.php?semestre=' . $s['id']) ?>"><?= (int) $s['nb_matieres'] ?></a></td>
                        <td data-label="Ordre"><?= (int) $s['ordre'] ?></td>
                        <td data-label="Statut"><?= $s['actif'] ? '<span class="badge badge-succes">Visible</span>' : '<span class="badge badge-neutre">Masqué</span>' ?></td>
                        <td class="col-actions">
                            <a class="btn btn-secondaire btn-sm" href="<?= url('admin/semestres.php?modifier=' . $s['id']) ?>"><?= icone('modifier') ?> Modifier</a>
                            <form method="post" class="en-ligne" data-confirmer="Supprimer le <?= e($s['nom']) ?> (<?= e($s['filiere_nom'] . ' · ' . $s['niveau_nom']) ?>) ?">
                                <?= csrf_champ() ?>
                                <input type="hidden" name="action" value="supprimer">
                                <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
                                <button class="btn btn-danger btn-sm" type="submit" <?= $s['nb_matieres'] ? 'disabled title="Contient des matières : désactivez-le plutôt"' : '' ?>><?= icone('supprimer') ?><span class="visuellement-cache">Supprimer</span></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </section>

    <section class="panneau" id="formulaire">
        <h2 class="panneau-titre"><?= icone($modeEdition ? 'modifier' : 'plus') ?> <?= $modeEdition ? 'Modifier le semestre' : 'Ajouter un semestre' ?></h2>
        <form method="post" action="<?= url('admin/semestres.php') ?>" novalidate>
            <?= csrf_champ() ?>
            <input type="hidden" name="action" value="enregistrer">
            <?php if ($modeEdition): ?><input type="hidden" name="id" value="<?= (int) $e['id'] ?>"><?php endif; ?>

            <div class="champ">
                <label for="niveau_id">Filière · Niveau <span class="requis">*</span></label>
                <select id="niveau_id" name="niveau_id" required<?= aria_invalide($erreurs, 'niveau_id') ?>>
                    <option value="">— Choisir —</option>
                    <?php foreach ($niveaux as $n): ?>
                        <option value="<?= (int) $n['id'] ?>"<?= selectionne($e['niveau_id'] ?? '', $n['id']) ?>><?= e($n['filiere_nom'] . ' · ' . $n['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= erreur_champ($erreurs, 'niveau_id') ?>
            </div>
            <div class="champ">
                <label for="nom">Nom du semestre <span class="requis">*</span></label>
                <input id="nom" name="nom" required maxlength="50" list="noms-semestres" placeholder="ex. Semestre 3" value="<?= e($e['nom'] ?? '') ?>"<?= aria_invalide($erreurs, 'nom') ?>>
                <datalist id="noms-semestres"><?php for ($i = 1; $i <= 10; $i++): ?><option value="Semestre <?= $i ?>"><?php endfor; ?></datalist>
                <?= erreur_champ($erreurs, 'nom') ?>
            </div>
            <div class="champs-ligne">
                <div class="champ">
                    <label for="ordre">Ordre d'affichage</label>
                    <input id="ordre" name="ordre" type="number" min="0" max="999" value="<?= (int) ($e['ordre'] ?? 0) ?>">
                </div>
                <div class="champ champ-case">
                    <label><input type="checkbox" name="actif" value="1"<?= !empty($e['actif']) ? ' checked' : '' ?>> Visible par les étudiants</label>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primaire"><?= icone('valider') ?> <?= $modeEdition ? 'Enregistrer' : 'Ajouter' ?></button>
                <?php if ($modeEdition): ?><a class="btn btn-secondaire" href="<?= url('admin/semestres.php') ?>">Annuler</a><?php endif; ?>
            </div>
        </form>
    </section>
</div>
