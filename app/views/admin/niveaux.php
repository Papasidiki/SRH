<?php
/** Gestion des niveaux. Variables : $niveaux, $filieres, $filtreFiliere, $edition, $erreurs */
$e = $edition ?? ['actif' => 1, 'ordre' => 1, 'filiere_id' => $filtreFiliere];
$modeEdition = !empty($e['id']);
?>
<div class="colonnes colonnes-form">
    <section class="panneau">
        <div class="panneau-entete">
            <h2 class="panneau-titre"><?= icone('calques') ?> Niveaux <span class="filtre-nombre"><?= count($niveaux) ?></span></h2>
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
        <?php if (!$niveaux): ?>
            <p class="panneau-vide">Aucun niveau pour le moment.</p>
        <?php else: ?>
        <div class="tableau-conteneur">
            <table class="tableau">
                <thead><tr><th>Niveau</th><th>Filière</th><th>Semestres</th><th>Ordre</th><th>Statut</th><th class="col-actions">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($niveaux as $n): ?>
                    <tr>
                        <td data-label="Niveau"><strong><?= e($n['nom']) ?></strong></td>
                        <td data-label="Filière"><?= e($n['filiere_nom']) ?></td>
                        <td data-label="Semestres"><?= (int) $n['nb_semestres'] ?></td>
                        <td data-label="Ordre"><?= (int) $n['ordre'] ?></td>
                        <td data-label="Statut"><?= $n['actif'] ? '<span class="badge badge-succes">Visible</span>' : '<span class="badge badge-neutre">Masqué</span>' ?></td>
                        <td class="col-actions">
                            <a class="btn btn-secondaire btn-sm" href="<?= url('admin/niveaux.php?modifier=' . $n['id']) ?>"><?= icone('modifier') ?> Modifier</a>
                            <form method="post" class="en-ligne" data-confirmer="Supprimer le niveau <?= e($n['nom']) ?> (<?= e($n['filiere_nom']) ?>) ?">
                                <?= csrf_champ() ?>
                                <input type="hidden" name="action" value="supprimer">
                                <input type="hidden" name="id" value="<?= (int) $n['id'] ?>">
                                <button class="btn btn-danger btn-sm" type="submit" <?= $n['nb_semestres'] ? 'disabled title="Contient des semestres : désactivez-le plutôt"' : '' ?>><?= icone('supprimer') ?><span class="visuellement-cache">Supprimer</span></button>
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
        <h2 class="panneau-titre"><?= icone($modeEdition ? 'modifier' : 'plus') ?> <?= $modeEdition ? 'Modifier le niveau' : 'Ajouter un niveau' ?></h2>
        <form method="post" action="<?= url('admin/niveaux.php') ?>" novalidate>
            <?= csrf_champ() ?>
            <input type="hidden" name="action" value="enregistrer">
            <?php if ($modeEdition): ?><input type="hidden" name="id" value="<?= (int) $e['id'] ?>"><?php endif; ?>

            <div class="champ">
                <label for="filiere_id">Filière <span class="requis">*</span></label>
                <select id="filiere_id" name="filiere_id" required<?= aria_invalide($erreurs, 'filiere_id') ?>>
                    <option value="">— Choisir —</option>
                    <?php foreach ($filieres as $f): ?>
                        <option value="<?= (int) $f['id'] ?>"<?= selectionne($e['filiere_id'] ?? '', $f['id']) ?>><?= e($f['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= erreur_champ($erreurs, 'filiere_id') ?>
            </div>
            <div class="champ">
                <label for="nom">Nom du niveau <span class="requis">*</span></label>
                <input id="nom" name="nom" required maxlength="50" list="noms-niveaux" placeholder="ex. L2, L3, Master 1" value="<?= e($e['nom'] ?? '') ?>"<?= aria_invalide($erreurs, 'nom') ?>>
                <datalist id="noms-niveaux"><option value="L1"><option value="L2"><option value="L3"><option value="Master 1"><option value="Master 2"></datalist>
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
                <?php if ($modeEdition): ?><a class="btn btn-secondaire" href="<?= url('admin/niveaux.php') ?>">Annuler</a><?php endif; ?>
            </div>
            <p class="champ-aide">Après avoir créé un niveau, ajoutez ses semestres dans « Gestion des semestres ».</p>
        </form>
    </section>
</div>
