<?php
/** Gestion des matières. Variables : $matieres, $semestres, $filieres, $filtreFiliere, $filtreSemestre, $edition, $erreurs */
$e = $edition ?? ['actif' => 1, 'ordre' => 0, 'semestre_id' => $filtreSemestre];
$modeEdition = !empty($e['id']);
?>
<div class="colonnes colonnes-form">
    <section class="panneau">
        <div class="panneau-entete">
            <h2 class="panneau-titre"><?= icone('livre') ?> Matières <span class="filtre-nombre"><?= count($matieres) ?></span></h2>
            <form method="get" class="filtre-rapide">
                <label for="filtre-semestre" class="visuellement-cache">Filtrer par semestre</label>
                <select id="filtre-semestre" name="semestre" data-soumission-auto>
                    <option value="">Tous les semestres</option>
                    <?php foreach ($semestres as $s): ?>
                        <option value="<?= (int) $s['id'] ?>"<?= selectionne($filtreSemestre, $s['id']) ?>><?= e($s['filiere_nom'] . ' · ' . $s['niveau_nom'] . ' · ' . $s['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>
        <?php if (!$matieres): ?>
            <p class="panneau-vide">Aucune matière pour le moment. Ajoutez la première avec le formulaire.</p>
        <?php else: ?>
        <div class="tableau-conteneur">
            <table class="tableau">
                <thead><tr><th>Matière</th><th>Filière · Niveau · Semestre</th><th>Ressources</th><th>Statut</th><th class="col-actions">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($matieres as $m): ?>
                    <tr>
                        <td data-label="Matière">
                            <strong><?= e($m['nom']) ?></strong>
                            <?php if ($m['description']): ?><small class="cellule-aide"><?= e(tronquer($m['description'], 70)) ?></small><?php endif; ?>
                        </td>
                        <td data-label="Emplacement"><?= e($m['filiere_nom'] . ' · ' . $m['niveau_nom'] . ' · ' . $m['semestre_nom']) ?></td>
                        <td data-label="Ressources"><?= (int) $m['nb_ressources'] ?></td>
                        <td data-label="Statut"><?= $m['actif'] ? '<span class="badge badge-succes">Visible</span>' : '<span class="badge badge-neutre">Masquée</span>' ?></td>
                        <td class="col-actions">
                            <a class="btn btn-secondaire btn-sm" href="<?= url('admin/matieres.php?modifier=' . $m['id']) ?>"><?= icone('modifier') ?> Modifier</a>
                            <form method="post" class="en-ligne" data-confirmer="Supprimer la matière « <?= e($m['nom']) ?> » ?">
                                <?= csrf_champ() ?>
                                <input type="hidden" name="action" value="supprimer">
                                <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                                <button class="btn btn-danger btn-sm" type="submit" <?= $m['nb_ressources'] ? 'disabled title="Contient des ressources : désactivez-la plutôt"' : '' ?>><?= icone('supprimer') ?><span class="visuellement-cache">Supprimer</span></button>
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
        <h2 class="panneau-titre"><?= icone($modeEdition ? 'modifier' : 'plus') ?> <?= $modeEdition ? 'Modifier la matière' : 'Ajouter une matière' ?></h2>
        <form method="post" action="<?= url('admin/matieres.php') ?>" novalidate>
            <?= csrf_champ() ?>
            <input type="hidden" name="action" value="enregistrer">
            <?php if ($modeEdition): ?><input type="hidden" name="id" value="<?= (int) $e['id'] ?>"><?php endif; ?>
            <?php if ($filtreSemestre): ?><input type="hidden" name="retour_semestre" value="<?= (int) $filtreSemestre ?>"><?php endif; ?>

            <div class="champ">
                <label for="semestre_id">Filière · Niveau · Semestre <span class="requis">*</span></label>
                <select id="semestre_id" name="semestre_id" required<?= aria_invalide($erreurs, 'semestre_id') ?>>
                    <option value="">— Choisir —</option>
                    <?php foreach ($semestres as $s): ?>
                        <option value="<?= (int) $s['id'] ?>"<?= selectionne($e['semestre_id'] ?? '', $s['id']) ?>><?= e($s['filiere_nom'] . ' · ' . $s['niveau_nom'] . ' · ' . $s['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= erreur_champ($erreurs, 'semestre_id') ?>
            </div>
            <div class="champ">
                <label for="nom">Nom de la matière <span class="requis">*</span></label>
                <input id="nom" name="nom" required maxlength="150" value="<?= e($e['nom'] ?? '') ?>"<?= aria_invalide($erreurs, 'nom') ?>>
                <?= erreur_champ($erreurs, 'nom') ?>
            </div>
            <div class="champ">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" maxlength="2000" placeholder="Objectifs, contenu du cours…"<?= aria_invalide($erreurs, 'description') ?>><?= e($e['description'] ?? '') ?></textarea>
                <?= erreur_champ($erreurs, 'description') ?>
            </div>
            <div class="champs-ligne">
                <div class="champ">
                    <label for="ordre">Ordre d'affichage</label>
                    <input id="ordre" name="ordre" type="number" min="0" max="999" value="<?= (int) ($e['ordre'] ?? 0) ?>">
                    <p class="champ-aide">0 = ordre alphabétique.</p>
                </div>
                <div class="champ champ-case">
                    <label><input type="checkbox" name="actif" value="1"<?= !empty($e['actif']) ? ' checked' : '' ?>> Visible par les étudiants</label>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primaire"><?= icone('valider') ?> <?= $modeEdition ? 'Enregistrer' : 'Ajouter' ?></button>
                <?php if ($modeEdition): ?><a class="btn btn-secondaire" href="<?= url('admin/matieres.php') ?>">Annuler</a><?php endif; ?>
            </div>
        </form>
    </section>
</div>
