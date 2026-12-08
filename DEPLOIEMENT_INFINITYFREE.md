# Déployer SRH sur InfinityFree (hébergement gratuit + sous-domaine)

Guide pas à pas pour débutant. Aucune étape n'est automatique : vous gardez la main à chaque moment.

> ⚠️ **Règle d'or** : le fichier `.env` contient vos mots de passe. Il ne doit **jamais** être envoyé sur
> GitHub. Sur le serveur, on crée un **nouveau** `.env` à la main (étape 5).

---

## 0. Ce qu'il faut savoir sur InfinityFree

| Limite | Conséquence pour SRH |
|---|---|
| Racine du site non modifiable (`htdocs`) | Le `.htaccess` à la racine du projet redirige tout vers `public/`. Fonctionne pour le **domaine principal** du compte : créez le sous-domaine SRH **en premier** sur le compte. |
| Vues SQL interdites | Le code n'utilise plus la vue `v_publications` (requête écrite en PHP). On n'importe pas la vue. |
| Pas de connexion à la base depuis votre PC | `database/migrate.php` ne peut pas être utilisé : la base est importée avec phpMyAdmin (étape 4). |
| Taille de fichier limitée (10 Mo conseillé) | `UPLOAD_MAX_MB=10` dans le `.env` du serveur. |
| Sites de partage de fichiers interdits | Quelques documents de cours sont tolérés. Pour beaucoup de documents, passez au stockage S3 (Cloudflare R2, voir `README.md` section 8). |
| Pas d'accès aux journaux d'erreurs | En cas de page blanche, passer temporairement `APP_ENV=local`, puis remettre `production`. |

---

## 1. Créer le compte et le sous-domaine

1. Créez un compte sur InfinityFree, puis **Create Account** (compte d'hébergement).
2. Choisissez un **sous-domaine gratuit** (ex. `srh-etudiants.infinityfreeapp.com`). C'est le domaine principal du compte.
3. Attendez que le compte soit actif (quelques minutes).

## 2. Activer le HTTPS

Dans le panneau du compte : **SSL Certificates** → demandez un certificat gratuit pour votre sous-domaine,
puis installez-le. Le cookie de session devient alors automatiquement « Secure ».

## 3. Créer la base de données

1. Panneau → **MySQL Databases** → créez une base (ex. `srh`).
2. Notez les 4 informations affichées (à garder pour vous, **jamais** sur GitHub) :
   - **MySQL Hostname** (ex. `sqlXXX.infinityfree.com`)
   - **MySQL Database Name** (ex. `if0_XXXXXXXX_srh`)
   - **MySQL Username** (ex. `if0_XXXXXXXX`)
   - **MySQL Password** (le mot de passe du compte d'hébergement, visible dans le panneau)

## 4. Transférer la base locale vers InfinityFree

### 4.1 Exporter (sur votre PC, XAMPP démarré)
Dans PowerShell, depuis `C:\xampp\htdocs\SRC`. Cette commande **lit** la base sans la modifier :
```
C:\xampp\mysql\bin\mysqldump.exe -u root --single-transaction --skip-triggers --no-tablespaces --default-character-set=utf8mb4 --ignore-table=tsr_database.v_publications tsr_database --result-file=database\backups\srh_infinityfree.sql
```
- Pas de `--databases` : le fichier ne contient ni `CREATE DATABASE` ni `USE tsr_database`
  (la base en ligne porte un autre nom).
- `--ignore-table=...v_publications` : la vue n'est pas exportée (interdite sur InfinityFree).
- Le fichier est créé dans `database/backups/`, qui n'est jamais publié sur GitHub.

### 4.2 Vérifier le fichier
Ouvrez `srh_infinityfree.sql` avec le Bloc-notes. Si la **première ligne** contient
`enable the sandbox mode`, supprimez **uniquement cette ligne** puis enregistrez
(particularité des versions récentes de MariaDB, refusée par certains serveurs).

### 4.3 Importer
Panneau → **MySQL Databases** → **phpMyAdmin** à côté de votre base → onglet **Importer** →
choisissez `srh_infinityfree.sql` → **Exécuter**. Vous devez voir les 11 tables
(`administrateurs`, `filieres`, `cours`, `ressources`…).

Votre compte administrateur est transféré avec son mot de passe : vous vous connecterez avec vos identifiants habituels.

## 5. Envoyer les fichiers (FTP)

1. Installez **FileZilla Client** (gratuit) depuis le site officiel `filezilla-project.org`.
2. Panneau → **FTP Details** : notez l'hôte (`ftpupload.net`), l'utilisateur (`if0_…`), le mot de passe, le port 21.
3. Connectez-vous et ouvrez le dossier **`htdocs`**. S'il contient un fichier d'exemple d'InfinityFree
   (ex. `index2.html`), vous pouvez le laisser : il ne gêne pas.
4. Envoyez dans `htdocs` **uniquement** :

| À envoyer | À NE PAS envoyer |
|---|---|
| `.htaccess` (racine) | `.env` de votre PC |
| `app/` | `.git/` |
| `config/` | `database/backups/` |
| `public/` | `Claude Setup.exe` ou tout `.exe` |
| `storage/` (avec ses `.htaccess`, sans `install.lock`) | `storage/uploads/` sauf son `.htaccess` |
| `database/.htaccess` et `database/migrations/` (facultatif) | |

5. Dans FileZilla, **créez** le fichier `htdocs/.env` (clic droit → *Créer un nouveau fichier*), puis
   modifiez-le avec ce contenu, en remplaçant les valeurs entre `<…>` :

```
APP_NAME="SRH - Student Resource Hub"
APP_ENV=production
APP_URL=https://<votre-sous-domaine>.infinityfreeapp.com
APP_TIMEZONE=UTC

DB_HOST=<MySQL Hostname>
DB_PORT=3306
DB_NAME=<MySQL Database Name>
DB_USER=<MySQL Username>
DB_PASS=<MySQL Password>

INSTALL_ENABLED=false
INSTALL_TOKEN=<une longue phrase aléatoire, différente de celle du PC>

STORAGE_DRIVER=local
UPLOAD_MAX_MB=10

S3_ENDPOINT=
S3_REGION=
S3_BUCKET=
S3_ACCESS_KEY=
S3_SECRET_KEY=
```

> Astuce : si FileZilla n'affiche pas `.env`, activez *Serveur → Forcer l'affichage des fichiers cachés*.

## 6. Tester

| Adresse | Résultat attendu |
|---|---|
| `https://<sous-domaine>/` | Page d'accueil SRH |
| `https://<sous-domaine>/ressources.php` | Liste des ressources (même vide) |
| `https://<sous-domaine>/admin/` | Page de connexion, puis tableau de bord |
| `https://<sous-domaine>/.env` | **Refusé** (403 ou 404) |
| `https://<sous-domaine>/app/bootstrap.php` | **Refusé** (403 ou 404) |
| `https://<sous-domaine>/install.php` | **Introuvable** (404) |

Testez aussi l'ajout d'un petit PDF (moins de 10 Mo) depuis l'administration, puis son téléchargement.

## 7. Dépannage

| Problème | Solution |
|---|---|
| Page blanche ou « Une erreur est survenue » | Mettre `APP_ENV=local` dans `htdocs/.env`, recharger, lire l'erreur, puis **remettre `production`** |
| « Connexion impossible » à la base | Vérifier `DB_HOST` (ce n'est **pas** `localhost`), `DB_NAME`, `DB_USER`, `DB_PASS` |
| `CREATE VIEW command denied` à l'import | Le fichier contient encore la vue : refaire l'export avec `--ignore-table=tsr_database.v_publications` |
| Erreur à la 1re ligne de l'import | Supprimer la ligne `enable the sandbox mode` (étape 4.2) |
| Tous les styles manquent / liens cassés | Vérifier `APP_URL` (sans `/` à la fin, en `https://`) |
| « Le fichier dépasse la taille maximale » | Le fichier fait plus de 10 Mo : le compresser ou utiliser un lien externe |

## 8. Mettre à jour le site plus tard

1. Modifiez et testez en local (XAMPP).
2. Envoyez les fichiers modifiés avec FileZilla (jamais le `.env` du PC).
3. Si la structure de la base change (nouvelle migration), exécutez le fichier SQL de la migration
   dans phpMyAdmin (onglet SQL) **après** avoir exporté une sauvegarde de la base en ligne.
