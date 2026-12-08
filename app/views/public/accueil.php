<?php
/** Page d'accueil. Variables : $filieres, $categories, $compteurs */
$descriptionsCategories = [
    'cours'       => 'Vidéos YouTube, cours externes et supports PDF.',
    'exercices'   => 'Exercices d\'application, séries et corrigés.',
    'annales'     => 'Anciens devoirs surveillés, examens et corrigés.',
    'competences' => 'Compétences, logiciels et outils à maîtriser.',
];
?>
<section class="hero">
    <div class="conteneur hero-interieur">
        <p class="hero-surtitre"><?= icone('ecole') ?> Student Resource Hub</p>
        <h1 class="hero-titre">Toutes vos ressources universitaires<br class="masque-mobile"> réunies au même endroit.</h1>
        <p class="hero-texte">Cours en ligne, exercices, anciens DS et compétences à acquérir : retrouvez en quelques clics les supports de votre filière, de votre niveau et de votre semestre.</p>

        <form class="recherche" action="<?= url('recherche.php') ?>" method="get" role="search" data-recherche-instantanee="<?= url('recherche.php') ?>">
            <label for="recherche-accueil" class="visuellement-cache">Rechercher une matière ou une ressource</label>
            <span class="recherche-icone"><?= icone('recherche') ?></span>
            <input id="recherche-accueil" type="search" name="q" placeholder="Rechercher une matière, un cours, un exercice, un ancien DS…"
                   autocomplete="off" maxlength="100" aria-autocomplete="list" aria-controls="suggestions-accueil">
            <button type="submit" class="btn btn-primaire">Rechercher</button>
            <div class="suggestions" id="suggestions-accueil" role="listbox" hidden></div>
        </form>
    </div>
</section>

<section class="section" id="filieres">
    <div class="conteneur">
        <div class="section-entete">
            <h2>Explorez votre filière</h2>
            <p>Choisissez votre filière pour accéder aux niveaux, aux semestres puis aux matières.</p>
        </div>

        <?php if (!$filieres): ?>
            <div class="etat-vide">
                <?= icone('ecole', 'icone icone-xl') ?>
                <p>Aucune filière n'est disponible pour le moment.</p>
            </div>
        <?php else: ?>
            <div class="grille grille-3">
                <?php foreach ($filieres as $filiere): ?>
                    <article class="carte carte-filiere apparition">
                        <span class="carte-icone"><?= icone($filiere['icone']) ?></span>
                        <h3><?= e($filiere['nom']) ?></h3>
                        <p><?= e($filiere['description'] ?: 'Toutes les ressources de la filière ' . $filiere['nom'] . '.') ?></p>
                        <a class="btn btn-primaire carte-action" href="<?= url('filiere.php?id=' . $filiere['id']) ?>">
                            Découvrir <?= icone('fleche') ?>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="section section-blanche">
    <div class="conteneur">
        <div class="section-entete">
            <h2>Quatre types de ressources</h2>
            <p>Pour chaque matière, les ressources sont classées pour vous aider à apprendre, vous entraîner et réviser.</p>
        </div>
        <div class="grille grille-4">
            <?php foreach ($categories as $code => $categorie): ?>
                <a class="carte carte-categorie cat-<?= e($code) ?> apparition" href="<?= url('ressources.php?categorie=' . $code) ?>">
                    <span class="carte-icone"><?= icone($categorie['icone']) ?></span>
                    <h3><?= e($categorie['nom']) ?></h3>
                    <p><?= e($descriptionsCategories[$code] ?? $categorie['description']) ?></p>
                    <span class="carte-compteur"><?= e(pluriel($compteurs[$code] ?? 0, 'ressource', 'ressources')) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="conteneur">
        <div class="section-entete">
            <h2>Comment ça marche ?</h2>
            <p>Aucun compte n'est nécessaire : la plateforme est libre d'accès pour tous les étudiants.</p>
        </div>
        <ol class="etapes">
            <li class="apparition"><span class="etape-numero">1</span><h3>Choisissez votre filière</h3><p>Informatique, économie, gestion…</p></li>
            <li class="apparition"><span class="etape-numero">2</span><h3>Sélectionnez niveau et semestre</h3><p>L1, L2, L3, Master… puis le semestre.</p></li>
            <li class="apparition"><span class="etape-numero">3</span><h3>Ouvrez une matière</h3><p>Consultez, téléchargez ou ouvrez les ressources.</p></li>
        </ol>
    </div>
</section>
