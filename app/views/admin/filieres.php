<?php
/** Gestion des filières. Variables : $filieres, $edition, $erreurs */
$e = $edition ?? ['actif' => 1, 'ordre' => count($filieres) + 1, 'icone' => 'dossier'];
$modeEdition = !empty($e['id']);
?>
<div class="colonnes colonnes-form">
    <section class="panneau">
        <h2 class="panneau-titre"><?= icone('ecole') ?> Filières <span class="filtre-nombre"><?= count($filieres) ?></span></h2>
        <div class="tableau-conteneur">
            <table class="tableau">
                <thead><tr><th>Filière</th><th>Niveaux</th><th>Ordre</th><th>Statut</th><th class="col-actions">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($filieres as $f): ?>
                    <tr>
                        <td data-label="Filière">
                            <span class="cellule-titre"><span class="liste-icone"><?= icone($f['icone']) ?></span> <strong><?= e($f['nom']) ?></strong></span>
                            <?php if ($f['description']): ?><small class="cellule-aide"><?= e(tronquer($f['description'], 80)) ?></small><?php endif; ?>
                        </td>
                        <td data-label="Niveaux"><a href="<?= url('admin/niveaux.php?filiere=' . $f['id']) ?>"><?= (int) $f['nb_niveaux'] ?></a></td>
                        <td data-label="Ordre"><?= (int) $f['ordre'] ?></td>
                        <td data-label="Statut"><?= $f['actif'] ? '<span class="badge badge-succes">Visible</span>' : '<span class="badge badge-neutre">Masquée</span>' ?></td>
                        <td class="col-actions">
                            <a class="btn btn-secondaire btn-sm" href="<?= url('admin/filieres.php?modifier=' . $f['id']) ?>"><?= icone('modifier') ?> Modifier</a>
                            <form method="post" class="en-ligne" data-confirmer="Supprimer définitivement la filière « <?= e($f['nom']) ?> » ?">
                                <?= csrf_champ() ?>
                                <input type="hidden" name="action" value="supprimer">
                                <input type="hidden" name="id" value="<?= (int) $f['id'] ?>">
                                <button class="btn btn-danger btn-sm" type="submit" <?= $f['nb_niveaux'] ? 'disabled title="Contient des niveaux : désactivez-la plutôt"' : '' ?>><?= icone('supprimer') ?><span class="visuellement-cache">Supprimer</span></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="panneau" id="formulaire">
        <h2 class="panneau-titre"><?= icone($modeEdition ? 'modifier' : 'plus') ?> <?= $modeEdition ? 'Modifier la filière' : 'Ajouter une filière' ?></h2>
        <form method="post" action="<?= url('admin/filieres.php') ?>" novalidate>
            <?= csrf_champ() ?>
            <input type="hidden" name="action" value="enregistrer">
            <?php if ($modeEdition): ?><input type="hidden" name="id" value="<?= (int) $e['id'] ?>"><?php endif; ?>

            <div class="champ">
                <label for="nom">Nom de la filière <span class="requis">*</span></label>
                <input id="nom" name="nom" required maxlength="150" value="<?= e($e['nom'] ?? '') ?>"<?= aria_invalide($erreurs, 'nom') ?>>
                <?= erreur_champ($erreurs, 'nom') ?>
            </div>
            <div class="champ">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3" maxlength="1000"<?= aria_invalide($erreurs, 'description') ?>><?= e($e['description'] ?? '') ?></textarea>
                <?= erreur_champ($erreurs, 'description') ?>
            </div>
            <fieldset class="champ">
                <legend>Icône</legend>
                <div class="choix-icones">
                    <?php foreach (ICONES_FILIERES as $code => $libelle): ?>
                        <label class="choix-icone" title="<?= e($libelle) ?>">
                            <input type="radio" name="icone" value="<?= e($code) ?>"<?= ($e['icone'] ?? '') === $code ? ' checked' : '' ?>>
                            <span><?= icone($code) ?><span class="visuellement-cache"><?= e($libelle) ?></span></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>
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
                <?php if ($modeEdition): ?><a class="btn btn-secondaire" href="<?= url('admin/filieres.php') ?>">Annuler</a><?php endif; ?>
            </div>
        </form>
    </section>
</div>
