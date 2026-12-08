<?php /** À propos. Variables : $categories */ ?>
<section class="page-entete">
    <div class="conteneur">
        <?= partial('fil_ariane', ['elements' => [['À propos', null]]]) ?>
        <div class="page-entete-titre">
            <span class="carte-icone carte-icone-clair"><?= icone('info') ?></span>
            <div>
                <p class="page-surtitre">Student Resource Hub</p>
                <h1>À propos de SRH</h1>
                <p class="page-description"><?= e(config('app.slogan')) ?></p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="conteneur etroit texte-riche">
        <h2>Notre mission</h2>
        <p>SRH (<strong>Student Resource Hub</strong>) centralise les ressources pédagogiques de l'université : cours en ligne, exercices, anciens devoirs surveillés, annales et compétences à développer. Chaque ressource est classée par filière, niveau, semestre et matière pour être retrouvée en quelques secondes.</p>

        <h2>Libre accès pour les étudiants</h2>
        <p>Aucun compte n'est nécessaire. Il suffit de choisir sa filière, son niveau et son semestre, puis d'ouvrir la matière souhaitée. La barre de recherche permet aussi de retrouver directement une matière ou une ressource.</p>

        <h2>Ce que vous trouverez</h2>
        <div class="grille grille-2">
            <?php foreach ($categories as $code => $categorie): ?>
                <div class="carte carte-categorie cat-<?= e($code) ?>">
                    <span class="carte-icone"><?= icone($categorie['icone']) ?></span>
                    <h3><?= e($categorie['nom']) ?></h3>
                    <p><?= e($categorie['description']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <h2>Des contenus publiés par l'équipe pédagogique</h2>
        <p>Les ressources sont ajoutées par les administrateurs de la plateforme. Chaque publication est immédiatement visible par les étudiants.</p>

        <p class="texte-centre">
            <a class="btn btn-primaire" href="<?= url() ?>#filieres">Explorer les filières <?= icone('fleche') ?></a>
        </p>
    </div>
</section>
