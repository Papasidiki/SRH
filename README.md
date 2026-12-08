# SRH – Student Resource Hub

> Toutes vos ressources universitaires réunies au même endroit.

SRH est une plateforme web universitaire qui centralise les ressources pédagogiques :
**cours en ligne, exercices, anciens DS et annales, compétences à apprendre**,
classées par **filière → niveau → semestre → matière**.

- **Étudiants** : accès libre, sans compte.
- **Administrateurs** : publient et gèrent les ressources depuis un tableau de bord.
- **Super administrateur** : gère en plus la structure (filières, niveaux, semestres, matières) et les comptes.

Technologies : PHP 8 natif (architecture MVC légère), MySQL/MariaDB (PDO), HTML5, CSS3, JavaScript, sans framework.

---

## 1. Lancer le projet sur XAMPP

### Prérequis
- XAMPP avec **Apache** et **MySQL** démarrés (panneau de contrôle XAMPP → *Start*).
- PHP 8.1 ou plus récent (testé avec PHP 8.4), extensions `pdo_mysql`, `fileinfo`, `mbstring`.
- Le module Apache `mod_rewrite` activé (c'est le cas par défaut dans XAMPP).

### Étapes
1. Le projet se trouve dans `C:\xampp\htdocs\SRC`.
2. Le fichier `.env` contient la configuration (voir `.env.example` pour le modèle commenté).
3. La base `tsr_database` doit être à jour. Dans un terminal, depuis `C:\xampp\htdocs\SRC` :
   ```
   C:\xampp\php\php.exe database\migrate.php --statut
   ```
   Toutes les migrations doivent être marquées `[appliquée]`. Sinon, **faites d'abord une sauvegarde** (section 7), puis :
   ```
   C:\xampp\php\php.exe database\migrate.php
   ```
4. Ouvrez **http://localhost/SRC/** dans le navigateur.

---

## 2. Créer le premier super administrateur (une seule fois)

1. Ouvrez le fichier `.env` et copiez la valeur de `INSTALL_TOKEN`.
2. Allez sur **http://localhost/SRC/install.php**.
3. Collez le jeton, puis saisissez votre nom, votre e-mail et un mot de passe
   (10 caractères minimum, avec au moins une lettre et un chiffre).
4. Connectez-vous sur **http://localhost/SRC/admin/**.
5. Dans `.env`, remplacez `INSTALL_ENABLED=true` par `INSTALL_ENABLED=false`.

`install.php` se désactive automatiquement (page introuvable) dès qu'un administrateur existe :
le fichier `storage/install.lock` est créé. Il est impossible de créer un second « premier » compte.

---

## 3. Utilisation

### Espace étudiant (public)
| Page | Adresse |
|---|---|
| Accueil, recherche, filières | `/SRC/` |
| Niveaux d'une filière | `/SRC/filiere.php?id=…` |
| Semestres d'un niveau | `/SRC/niveau.php?id=…` |
| Matières d'un semestre | `/SRC/semestre.php?id=…` |
| Ressources d'une matière (filtrables par catégorie) | `/SRC/matiere.php?id=…` |
| Toutes les ressources | `/SRC/ressources.php` |
| Recherche | `/SRC/recherche.php?q=…` |

Boutons des ressources : **Consulter** (PDF dans le navigateur, vidéo YouTube), **Télécharger** (documents), **Ouvrir** (liens externes).

### Super administrateur : mise en place
1. **Gestion des niveaux** : ajouter L2, L3, Master 1… à une filière.
2. **Gestion des semestres** : ajouter les semestres de chaque niveau.
3. **Gestion des matières** : ajouter les matières officielles dans chaque semestre.
4. **Gestion des administrateurs** : créer les comptes. Un **mot de passe temporaire** est affiché
   **une seule fois** ; l'administrateur devra le changer à sa première connexion.

Un élément qui contient encore quelque chose (ex. une filière avec des niveaux) **ne peut pas être supprimé** :
décochez « Visible par les étudiants » pour le masquer. Les comptes administrateurs ne sont jamais
supprimés, seulement **désactivés** (l'historique des publications est conservé).

### Administrateur : publier une ressource
1. Menu **Cours en ligne**, **Exercices**, **Anciens DS et annales** ou **Compétences** → **Ajouter**.
2. Choisir la matière (les listes Filière / Niveau / Semestre aident à la trouver).
3. Saisir le titre et la description.
4. Choisir le type : **Document** (PDF, DOC, DOCX, PPT, PPTX), **Vidéo YouTube** ou **Lien externe**.
5. Laisser « Publier immédiatement » coché → la ressource est **visible tout de suite** par les étudiants.

Le bouton « marche/arrêt » de la liste masque ou republie une ressource sans la supprimer.

---

## 4. Organisation des fichiers

```
SRC/
├── .htaccess              redirige tout vers public/ (seul dossier accessible)
├── .env / .env.example    configuration (jamais accessible en ligne)
├── public/                ← SEULE PARTIE ACCESSIBLE DEPUIS LE NAVIGATEUR
│   ├── index.php, filiere.php, niveau.php, semestre.php, matiere.php,
│   │   ressources.php, recherche.php, a-propos.php
│   ├── telecharger.php    seule porte d'accès aux documents
│   ├── install.php        création du 1er super administrateur
│   ├── admin/             pages du tableau de bord
│   └── assets/            css/, js/, images/
├── app/
│   ├── bootstrap.php      démarrage commun à toutes les pages
│   ├── controllers/       logique de chaque page (admin/ pour le tableau de bord)
│   ├── models/            requêtes SQL (PDO, requêtes préparées)
│   ├── services/          Database, Auth, UploadValidator, storage/ (local, S3)
│   ├── helpers/           sécurité, URL, validation, format, icônes, vues
│   └── views/             HTML (layouts/, public/, admin/, partials/)
├── config/                app.php, database.php
├── storage/uploads/       documents envoyés (stockage local)
└── database/
    ├── migrations/        fichiers SQL numérotés (non destructifs)
    ├── migrate.php        outil de migration (ligne de commande uniquement)
    └── backups/           sauvegardes de la base
```

**Fonctionnement d'une page** : `public/filiere.php` charge `app/bootstrap.php` puis appelle
`PublicController->filiere()`. Le contrôleur vérifie les paramètres, interroge le modèle `Niveau`,
puis affiche la vue `app/views/public/filiere.php` dans la mise en page `app/views/layouts/public.php`.

---

## 5. Base de données (`tsr_database`)

| Table | Rôle |
|---|---|
| `filieres`, `niveaux`, `semestres`, `matieres` | Structure : filière → niveau → semestre → matière |
| `cours` | Cours en ligne (catégorie « cours ») |
| `ressources` | Exercices, annales, compétences (une contrainte interdit d'y mettre des cours) |
| `categories_ressources` | Les 4 catégories (noms, descriptions, icônes) |
| `v_publications` | Vue qui réunit `cours` et `ressources` (facultative : le code utilise désormais la même requête écrite en PHP, `Publication::SOURCE`, car certains hébergeurs interdisent les vues) |
| `administrateurs` | Comptes (mot de passe haché avec `password_hash`) |
| `logs_activites` | Historique des actions administratives |
| `tentatives_connexion` | Protection contre les essais de mots de passe en série |
| `migrations` | Migrations déjà appliquées |

Les clés étrangères sont en `ON DELETE RESTRICT` : MySQL refuse toute suppression qui casserait
les données (ex. supprimer une matière qui contient des ressources).

**Ajouter une migration** : créer `database/migrations/010_description.sql` (uniquement des
`CREATE TABLE IF NOT EXISTS`, `ADD COLUMN IF NOT EXISTS`…), sauvegarder la base, puis lancer `migrate.php`.

---

## 6. Sécurité mise en place

- **Injections SQL** : PDO avec requêtes réellement préparées partout.
- **XSS** : tout texte affiché passe par `e()` (`htmlspecialchars`) ; en-tête Content-Security-Policy.
- **CSRF** : jeton secret dans chaque formulaire, vérifié côté serveur ; déconnexion en POST.
- **Mots de passe** : `password_hash()` / `password_verify()`, 10 caractères minimum.
- **Sessions** : cookie HttpOnly + SameSite, nouvel identifiant à la connexion, expiration après 2 h d'inactivité.
- **Force brute** : blocage 15 min après 5 échecs pour un e-mail (20 pour une adresse IP).
- **Rôles** : chaque page d'administration vérifie la connexion et le rôle ; un administrateur reçoit
  une erreur 403 sur les pages du super administrateur. Il reste toujours au moins un super administrateur actif.
- **Fichiers** : extension autorisée + vrai type (`finfo`) + signature binaire + taille maximale ;
  stockage sous un nom aléatoire, hors de `public/`, exécution PHP désactivée dans `storage/` ;
  téléchargement uniquement via `telecharger.php`.
- **Accès** : seul `public/` est servi ; `.env`, `app/`, `config/`, `storage/`, `database/` renvoient 403.

---

## 7. Sauvegarde et restauration

Sauvegarde (à faire avant toute migration) :
```
C:\xampp\mysql\bin\mysqldump.exe -u root --single-transaction --routines --triggers --default-character-set=utf8mb4 --databases tsr_database --result-file=database\backups\tsr_database_AAAAMMJJ.sql
```
Pensez aussi à sauvegarder le dossier `storage/uploads/` (les documents envoyés).

Restauration : dans phpMyAdmin → *Importer* le fichier `.sql`, ou :
```
C:\xampp\mysql\bin\mysql.exe -u root < database\backups\tsr_database_AAAAMMJJ.sql
```
⚠️ Ces fichiers contiennent `USE tsr_database` : la restauration remplace les tables de cette base.

Une sauvegarde de la base **avant migration** et l'ancienne page d'accueil (`ancien_site/`) se trouvent dans `database/backups/`.

---

## 8. Stockage des documents (local ou cloud)

Le stockage est indépendant du reste du code (`app/services/storage/`).
Changer de fournisseur = modifier `.env`, sans toucher au code :

```
# Tests sur XAMPP
STORAGE_DRIVER=local

# En ligne : tout stockage compatible S3 (Amazon S3, Cloudflare R2, Backblaze B2, Wasabi…)
STORAGE_DRIVER=s3
S3_ENDPOINT=https://<compte>.r2.cloudflarestorage.com
S3_REGION=auto
S3_BUCKET=srh-documents          (bucket PRIVÉ)
S3_ACCESS_KEY=...
S3_SECRET_KEY=...
```
Chaque fichier mémorise son fournisseur (colonne `stockage`) : les anciens fichiers locaux restent
accessibles après le passage au cloud. Avec S3, l'étudiant est redirigé vers une adresse signée
valable 5 minutes ; le bucket reste privé.

⚠️ Le stockage S3 nécessite l'extension PHP `openssl` (présente chez tous les hébergeurs).
Sur ce PC, Windows bloque actuellement `php_openssl.dll` : le mode S3 ne peut être testé qu'en ligne.

---

## 9. Mise en ligne (checklist)

Pour InfinityFree (hébergement gratuit), suivez le guide détaillé : [DEPLOIEMENT_INFINITYFREE.md](DEPLOIEMENT_INFINITYFREE.md).

1. Copier le projet sur l'hébergement. Si possible, faire pointer la **racine du site sur `public/`** ;
   sinon, le `.htaccess` racine s'en charge.
2. Importer la base (sauvegarde `.sql`) ou lancer `php database/migrate.php`.
3. Dans `.env` :
   - `APP_ENV=production` (les erreurs ne sont plus affichées) ;
   - `APP_URL=https://votre-domaine` ;
   - `DB_USER` / `DB_PASS` : un utilisateur MySQL **dédié**, avec mot de passe ;
   - `INSTALL_ENABLED=false` (après création du super administrateur) ;
   - la configuration S3 si vous utilisez le cloud.
4. Activer le **HTTPS** (le cookie de session devient alors automatiquement « Secure »).
5. Vérifier `upload_max_filesize` et `post_max_size` du PHP de l'hébergeur (≥ `UPLOAD_MAX_MB`).
6. Vérifier que `storage/` est accessible en écriture par PHP.
7. Optionnel : supprimer `public/install.php` une fois l'installation terminée.

---

## 10. Dépannage

| Problème | Solution |
|---|---|
| Page blanche / erreur 500 | Mettre `APP_ENV=local` dans `.env` pour voir l'erreur, consulter `C:\xampp\apache\logs\error.log` |
| « Connexion impossible » à la base | Vérifier que MySQL est démarré et les valeurs `DB_*` de `.env` |
| Toutes les pages en 404 | Vérifier `mod_rewrite` et `AllowOverride All` dans `httpd.conf` |
| « Le fichier dépasse la taille maximale » | Augmenter `UPLOAD_MAX_MB` (.env) et `upload_max_filesize`/`post_max_size` (php.ini) |
| « Session expirée » sur un formulaire | Recharger la page puis renvoyer le formulaire |
| « Trop de tentatives » à la connexion | Attendre 15 minutes |
| Mot de passe administrateur oublié | Le super administrateur utilise « Réinitialiser le mot de passe » |
