# PhpProjectSiteResto

AP 2SLAM - projet du premier semestre
Contexte
site r3st0.fr,site de critique (Cf. lafourchette, tripadvisor, etc.)
Sujet tiré d'une production du CERTA https://www.reseaucerta.org/decouverte-mvc-et-acces-aux-donnees-dans-une-application-web-en-php


---

## Démarrage — promotion 2026–2027

Ce guide complète les crédits ci-dessus. Complétez-le avec les versions et les paramètres de votre environnement, sans publier de secrets personnels.

### 1. Vérifier l’environnement

Travaillez dans votre VM de développement. Ouvrez dans VS Code ou NetBeans le dossier contenant `index.php`.
Sur Windows, démarrez Apache et MySQL dans XAMPP.

```sh
php -v
php -m
mariadb --version (ou C:\xampp\mysql\bin\mysql.exe --version sur votre poste Windows)
git --version
```

PHP doit fournir `PDO` et `pdo_mysql`. MariaDB doit être démarré. Si un outil manque ou si vous ne disposez pas des droits nécessaires, sollicitez l’enseignant. Le projet ne nécessite ni Composer, ni npm, ni serveur Java. Le réglage NetBeans d’origine indique PHP 7.4 : adaptez la version de langage de l’IDE au PHP réellement installé, sans installer une ancienne version pour cette seule raison.

### 2. Importer la base utilisée par le site

Utilisez votre client SQL habituel avec un compte d’administration local. Sur une installation neuve, exécutez dans cet ordre :

1. `sql/resto2.sql` — crée et sélectionne `resto2`, puis importe les tables et les données ;
2. `sql/resto_create_utilisateur.sql` — crée le compte applicatif de démonstration et ses droits.

Exemple en terminal, si votre VM autorise l’administration MariaDB par `sudo` :

```sh
sudo mariadb < sql/resto2.sql
sudo mariadb < sql/resto_create_utilisateur.sql
```
Ou sur windows :
```sh
C:\xampp\mysql\bin\mysql.exe -u root < sql/resto2.sql
C:\xampp\mysql\bin\mysql.exe -u root < sql/resto_create_utilisateur.sql
```

Avec un compte administrateur nommé, utilisez `mariadb -u NOM_ADMIN -p` et l’import de votre client ; saisissez le mot de passe à l’invite. Ces commandes ne sont pas obligatoires si vous utilisez une interface SQL graphique.

**Ne relancez pas les scripts sur une base déjà utilisée.** Le script utilisateur n’est pas réexécutable tel quel si `resto_util@localhost` existe. Dans ce cas, vérifiez ses droits et utilisez les paramètres connus avec l’enseignant. Ne supprimez pas une base pour contourner une erreur d’import.

### 3. Contrôler la connexion

Aucun identifiant de base n’est écrit dans le code. `modele/dao/Bdd.class.php` lit, dans cet ordre :

1. les variables d’environnement `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` (hébergement, par exemple Coolify) ;
2. sinon le fichier `config.local.php`, ignoré par Git.

En local (ou sur un serveur sans variables d’environnement), copiez `config.example.php` en `config.local.php` puis complétez-le :

| Paramètre | Valeur pédagogique |
| --- | --- |
| Serveur | `localhost` |
| Base | `resto2` |
| Utilisateur | `resto_util` |
| Mot de passe de démonstration | `secret` |

Le mot de passe `secret` est commun au script de cours ; il ne doit pas être réutilisé pour un service exposé. Vérifiez le contenu de `git diff` avant chaque commit.

#### Mettre à jour une base existante

Avant de déployer les empreintes `password_hash()`, agrandissez la colonne `mdpU` (inutile sur une base créée avec le `resto2.sql` actuel) :

```sh
mariadb -u NOM_ADMIN -p resto2 < sql/iteration2_migration1.sql
```

Les anciens comptes gardent leur mot de passe : leur empreinte est recalculée à la première connexion.

#### Types de cuisine (itération 3)

À exécuter après l’import de `resto2.sql`, sur une installation neuve comme sur une base existante, **avant** de mettre le code en ligne. Sauvegardez d’abord une base déjà utilisée.

```sh
mariadb -u NOM_ADMIN -p resto2 < sql/iteration3_migration.sql
mariadb -u NOM_ADMIN -p resto2 < sql/iteration3_donnees_demo.sql
```

Remplacez `resto2` par le nom réel de la base (par exemple `lmoulinetprima_resto2`). Le second script est facultatif : ses associations sont inventées pour la démonstration. Les deux scripts sont relançables. Contrôle : la page `?action=cuisines` liste 11 types, et `php tests/dao/testTypeCuisineDAO.php` n’affiche que des `OK`.

### 4. Lancer le site

Dans le dossier contenant `index.php` :

```sh
php -S localhost:8000
```

Laissez le terminal ouvert. Dans le navigateur **de la même VM**, ouvrez `http://localhost:8000/`, puis la liste et une fiche. Commencez avec une session de navigation vierge. Arrêtez le serveur avec `Ctrl+C`. Si le port 8000 est occupé, utilisez par exemple 8001 et adaptez l’URL.

Le serveur intégré sert aux essais locaux. L’extension VS Code « Live Server » ne remplace pas un serveur PHP. Ne double-cliquez pas sur `index.php`.

### 5. Travailler en équipe

- Créer les cinq Issues et le Milestone à partir du sujet, puis attribuer les responsabilités.
- Pour chaque contribution : branche issue de `dev` à jour, commits précis, actualisation de `dev` dans la branche, tests, push, MR vers `dev`, relecture par un équipier.
- Utiliser `Refs #NUMERO` avec le numéro GitLab réel. Fermer l’Issue après validation et intégration.
- Les modèles `.gitlab/issue_templates/Travail.md` et `.gitlab/merge_request_templates/Contribution.md` sont disponibles dans GitLab après leur premier push.
- À la livraison : MR `dev` vers `main`, conserver `dev` et son historique, puis tag `v0.1.0` et Release.

Se référer aux deux documents Git/GitLab déjà étudiés pour les manipulations détaillées.

### 6. Compléter les livrables

- `docs/iteration1.md` : équipe, décisions, tests, MVC, analyse et bilan.
- `sql/iteration1_requetes.sql` : requête demandée à écrire et exécuter.
- `docs/captures/` : preuves utiles, sans mots de passe ni données personnelles ajoutées.
- Le présent README : préciser votre procédure et vérifier qu’un équipier peut la reproduire.

Les scripts historiques dans `tests/` sont des essais manuels. Certains exercent des fonctions incomplètes ou peuvent modifier les données. Lisez-les avant exécution ; suivez les deux appels ciblés demandés dans le sujet.

### Informations à renseigner par l’équipe

- Membres et identifiant d’équipe : Timothé Rennesson, Louis MOULINET. Equipe 6
- Versions PHP / MariaDB / système : PHP 8.2.12, MySQL 10.4.32-MariaDB, Windows 11 25H2
- Procédure réellement testée et éventuels écarts : …
- Date et équipier ayant reproduit l’installation : 21/09/2026 | Louis MOULINET

### Dépannage

| Message ou symptôme | Vérification |
| --- | --- |
| `could not find driver` | Vérifier `pdo_mysql` dans le PHP du terminal |
| `Access denied` | Vérifier compte, hôte, mot de passe et droits |
| `Unknown database` | Vérifier l’import et le nom de base |
| `Table already exists` | Examiner la base existante avant de réimporter |
| Code PHP affiché / téléchargement | Utiliser une URL HTTP servie par PHP |
| Port occupé | Arrêter l’ancien serveur ou changer de port |

Référence de lancement : https://www.php.net/manual/fr/features.commandline.webserver.php
