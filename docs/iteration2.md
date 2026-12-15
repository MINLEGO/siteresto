# R3st0.fr - Itération 2 : Fiabilisation

Équipe : [Toi] (facilitateur / Scrum Master, dev) et [Équipier] (dev, déploiement)
Séances : 5 et 12 octobre 2026
Milestone GitLab : « Itération 2 - Fiabilisation » (échéance 05/10/2026)

## 1. Objectif et périmètre initial

**Objectif (proposé au PO le 05/10, à valider) :**
« À la fin de l'itération, un visiteur verra un classement correct des restaurants avec leur note moyenne, sera informé clairement lorsqu'une action est inconnue ou qu'une adresse e-mail est déjà inscrite, et pourra se connecter via un parcours sécurisé ; nous vérifierons ce résultat avec les cas de test consignés dans ce fichier. »

**Périmètre engagé (5 tickets) :**

| Repère | Issue GitLab | Besoin | Taille | Priorité validée | Responsable | Statut |
|---|---|---|---|---|---|---|
| I2-01 | #? | Action inconnue | S | Haute | [Toi] | Codé, à tester |
| I2-03 | #8 | Classement accueil | S/M | Haute | [Toi] | Terminé |
| I2-04 | #? | Moyenne sur fiche | S | | [Toi] | Codé, à tester |
| I2-07 | #? | Requêtes préparées (connexion) | S/M | | [Équipier] | Codé partiellement, à tester |
| I2-06 | #? | Email déjà inscrit | S | | [Équipier] | Codé, à tester |

**Ticket bonus (seulement si le temps le permet) :**

| Repère | Issue GitLab | Besoin | Taille | Priorité validée | Responsable | Statut |
|---|---|---|---|---|---|---|
| I2-05 | #12 (commit `78cca67`) | Code postal | S | | À définir | Codé, à tester |

**Reportés (restent ouverts dans le backlog, à confirmer avec le PO) :**
- I2-02 Hachage des mots de passe : migration des comptes existants trop risquée pour le temps disponible
- I2-08 Recherche multicritère : code modifié le 02/11 hors périmètre, à valider (voir section 5)
- I2-09 Recherche sans résultat : code ajouté le 02/11 hors périmètre, à valider (voir section 5)
- I2-10 Image de remplacement
- I2-11 Continuité de connexion (à valider par les tests seulement si le PO le demande)
- I2-12 Consultation sur mobile

## 2. Points d'équipe (5 min, début et milieu de séance)

### Lundi 5 octobre
**14h00 - Point de démarrage**
- Où en sommes-nous : 
- Prochain travail utile : 
- Obstacles : 
- Décision : 

**16h00 - Point de mi-séance**
- Où en sommes-nous : 
- Prochain travail utile : 
- Obstacles : 
- Décision : 

### Lundi 12 octobre
**14h00 - Point de démarrage**
- Où en sommes-nous : 
- Prochain travail utile : 
- Obstacles : 
- Décision : 

**16h00 - Point de mi-séance**
- Où en sommes-nous : 
- Prochain travail utile : 
- Obstacles : 
- Décision : 

## 3. Échange avec le Product Owner (05/10)

Questions posées et réponses :

Mail envoyé au PO le 05/10/2026 à [heure]. Réponse reçue le : [date / heure].

| Question | Réponse du PO |
|---|---|
| I2-01 : message d'action inconnue dans l'accueil ou dans une page dédiée ? | |
| I2-03 : règle de départage des moyennes égales ? | Règle stable : ordre alphabétique (`nomR ASC`) |
| I2-04 : nombre de décimales à afficher ? | |
| I2-06 : formulation du message et lien vers la connexion ? | |
| Report de I2-02 (hachage) accepté, ou à intégrer à la place d'un autre ticket ? | |
| Ordre de priorité demandé (si le PO en fixe un) | |

**Hypothèses de travail en attendant la réponse** (à ajuster si le PO répond autrement) :
- I2-03 : départage par moyenne décroissante puis nom alphabétique croissant
- I2-04 : une décimale (implémentée, voir section 5)
- I2-01 : message affiché dans une page dédiée avec lien vers l'accueil (implémentée, voir section 5)

## 4. Décisions et ajustements datés

| Date | Décision / arbitrage | Raison | Effet sur l'objectif |
|---|---|---|---|
| 05/10/2026 | Périmètre initial proposé au PO | Cadrage des 8h de cours | Sélection de 5 tickets prioritaires |
| 12/10/2026 | Départage des égalités sur I2-03 par nom croissant | Assurer un ordre d'affichage stable et déterministe | Conforme aux critères d'acceptation |
| 05/10/2026 | Traitement des actions inconnues (I2-01), détection des doublons d'email (I2-06) et requête préparée sur la connexion (I2-07) | [Raison à compléter] | Codé ; I2-07 limité à `getOneByMail` pour l'instant |
| 02/11/2026 | Ajout de la moyenne numérique sur la fiche (I2-04) et de la validation du code postal (I2-05, #12) | [Raison à compléter] | Bonus I2-05 réalisé pendant l'itération |
| 02/11/2026 | Modifications de I2-08 et I2-09, pourtant reportés | [Raison à compléter] | À confirmer avec le PO ; à retirer du périmètre livré si non validé |

## 5. Suivi par ticket

Pour chaque ticket : lien vers l'Issue, scénario de reproduction et résultat attendu, cause et localisation, solution et justification, tests (données, résultats, conclusion).

### I2-01 - Action inconnue (Issue #?)
- **Reproduction** :
  - Ouvrir une URL dont le paramètre `action` n'existe pas dans la liste (par exemple `index.php?action=xyz`).
  - Résultat avant correction : retour silencieux sur l'accueil.
  - Résultat attendu : page « Action inconnue » avec un lien « Retour à l'accueil ».
- **Cause / localisation** :
  - Localisation : `includes/controleurPrincipal.inc.php`, fonction `controleurPrincipal()`.
  - Cause : une action absente de la liste renvoyait `accueil.php` (clé `defaut`).
- **Solution** :
  - Une action inconnue renvoie désormais `actionInconnue.php` (commit `37dfa30`).
  - Nouvelle page `controleur/actionInconnue.php` (commit `ea1dbef`) : titre, message et lien vers l'accueil.
  - L'action `accueil` reste explicitement déclarée dans la liste.
  - Justification : page dédiée avec lien vers l'accueil, conforme à l'hypothèse de travail en section 3 (réponse du PO non reçue).
- **Tests** :
  - À réaliser : URL avec action inconnue, URL avec `action=accueil`, URL sans paramètre.
- **Conclusion** :
  - Codé. Tests à faire.

### I2-03 - Classement accueil (Issue #8)
- **Reproduction** :
  - Sur la page d'accueil (`index.php`), observer les quatre restaurants mis en avant.
  - Résultat incorrect : un restaurant ayant beaucoup de petites notes passait devant un restaurant ayant moins de critiques mais une note moyenne nettement supérieure.
- **Cause / localisation** :
  - Localisation : `modele/dao/RestoDAO.class.php`, méthode `getTop4()`.
  - Cause : la requête SQL effectuait un tri sur `SUM(note) AS NotesCumulees` au lieu d'une moyenne arithmétique.
- **Solution** :
  - Remplacement de l'agrégat SQL par `AVG(c.note) AS moyenne`.
  - Exclusion des établissements sans note via `INNER JOIN critiquer c ON r.idR = c.idR` et `WHERE c.note IS NOT NULL`.
  - Tri par moyenne décroissante (`ORDER BY moyenne DESC`) et tri secondaire par nom (`nomR ASC`) pour départager les égalités de manière stable.
  - Conservation de `LIMIT 4`.
  - Les tests unitaires `tests/dao/testRestoDAO.php` ont été adaptés (commit `26a97d5`).
- **Tests** :
  - Données : table `resto` et `critiquer` de la base `resto2`.
  - Requête de contrôle exécutée dans MariaDB :
    ```sql
    SELECT r.idR, r.nomR, AVG(c.note) AS moyenne
    FROM resto r
    INNER JOIN critiquer c ON r.idR = c.idR
    WHERE c.note IS NOT NULL
    GROUP BY r.idR, r.nomR, numAdrR, voieAdrR, cpR, villeR, latitudeDegR, longitudeDegR, descR, horairesR
    ORDER BY moyenne DESC, nomR ASC
    LIMIT 4;
    ```
  - Résultat observé : seuls les restaurants notés sont retournés (4 maximum). L'ordre d'affichage sur l'accueil correspond parfaitement aux meilleures moyennes.
- **Conclusion** :
  - Tous les critères d'acceptation du ticket #8 sont validés.

### I2-04 - Moyenne sur fiche (Issue #?)
- **Reproduction** :
  - Ouvrir la fiche d'un restaurant noté.
  - Résultat avant correction : seule l'icône correspondant à la moyenne arrondie à l'entier était affichée, sans valeur numérique.
  - Résultat attendu : la note moyenne avec une décimale, affichée avec une virgule (par exemple `4,3/5`). Sans note : « Aucune note pour le moment ».
- **Cause / localisation** :
  - `controleur/detailResto.php` : la moyenne était arrondie à l'entier avant d'être transmise à la vue.
  - `modele/dao/CritiqueDAO.class.php`, méthode `getNoteMoyenneByIdR()` : les notes égales à 0 entraient dans la moyenne.
- **Solution** :
  - Requête SQL : seules les notes `not null` et `> 0` sont prises en compte (commit `e002694`).
  - Le contrôleur transmet la moyenne exacte, arrondie à une décimale pour l'affichage, et garde l'arrondi entier pour choisir les icônes (commit `3cffee6`).
  - La vue affiche la valeur dans `<span id="noteMoyenne">` (commit `acac5d6`).
  - Justification : une décimale, conforme à l'hypothèse de travail en section 3.
- **Tests** :
  - À réaliser : fiche avec plusieurs notes, fiche avec une seule note, fiche sans note, fiche avec une note à 0.
- **Conclusion** :
  - Codé. Tests à faire.

### I2-06 - Email déjà inscrit (Issue #?)
- **Reproduction** :
  - S'inscrire avec une adresse e-mail déjà présente en base.
  - Résultat avant correction : message d'erreur technique issu de l'exception.
  - Résultat attendu : message clair indiquant que l'adresse est déjà utilisée.
- **Cause / localisation** :
  - `modele/dao/UtilisateurDAO.class.php`, méthode `insert()` : l'exception était recréée sans conserver l'erreur SQL d'origine, donc le doublon (code 1062) ne pouvait pas être identifié.
- **Solution** :
  - `insert()` conserve l'exception d'origine (commit `aad95fc`).
  - `controleur/inscription.php` intercepte uniquement le doublon (erreur 1062) et affiche : « Cette adresse e-mail est déjà utilisée. Veuillez utiliser une autre adresse ou vous connecter. » Les autres erreurs sont relancées.
  - L'échec de `updateMdp()` est désormais pris en compte dans le succès de l'inscription.
  - `index.php` : en cas d'erreur sur l'action `inscription`, message générique et réaffichage du formulaire.
  - `vue/vueInscription.php` : les champs saisis sont réaffichés, échappés avec `htmlspecialchars`.
- **Tests** :
  - À réaliser : inscription avec un email existant, inscription avec un email nouveau, erreur d'un autre type.
- **Conclusion** :
  - Codé. Le message ne contient pas encore de lien vers la connexion (question au PO en attente, section 3). Tests à faire.

### I2-07 - Requêtes préparées sur la connexion (Issue #?)
- **Reproduction** :
  - Saisir une adresse e-mail contenant un caractère spécial SQL dans le formulaire de connexion.
  - Résultat avant correction : la requête était construite par concaténation de la saisie.
- **Cause / localisation** :
  - `modele/dao/UtilisateurDAO.class.php`, méthode `getOneByMail()`.
- **Solution** :
  - Requête préparée avec le paramètre `:mailU` et `bindValue` (commit `f046391`).
  - Sur l'action `connexion`, `index.php` affiche un message générique « erreur de login ou de mot de passe » et journalise le détail côté serveur. Cela évite de révéler si un compte existe.
- **Périmètre** :
  - Seule `getOneByMail()` est modifiée dans les commits. Les autres requêtes de connexion et des DAO restent à relire.
- **Tests** :
  - À réaliser : connexion valide, mot de passe faux, email inconnu, email contenant `'` ou `"`.
- **Conclusion** :
  - Codé partiellement. Tests à faire.

### I2-05 - Code postal (bonus, Issue #12, commit `78cca67`)
- **Reproduction** :
  - Lancer une recherche par adresse ou multicritère avec un code postal qui n'est pas composé de cinq chiffres.
  - Résultat attendu : message d'erreur, sans requête en base. Un code postal vide reste accepté.
- **Cause / localisation** :
  - `controleur/rechercheResto.php` : aucun contrôle du format du code postal.
- **Solution** :
  - Contrôle côté serveur avec `/\A[0-9]{5}\z/`, avant l'appel aux DAO. La connexion à la base n'est ouverte que si le contrôle passe.
  - `vue/vueRechercheResto.php` : attributs `pattern="[0-9]{5}"` et `inputmode="numeric"`, et échappement des valeurs réaffichées.
- **Tests** :
  - À réaliser : `1234`, `123456`, `12a45`, vide, `75001`.
- **Conclusion** :
  - Codé. Tests à faire.

### I2-08 - Recherche multicritère (reporté, code modifié)
- **Modifications** :
  - `modele/dao/RestoDAO.class.php`, méthode `getAllMultiCriteres()` : filtres dynamiques combinés en ET (commit `785fcae`).
  - `controleur/rechercheResto.php` adapté à la méthode corrigée (commit `947252e`).
- **Conclusion** :
  - Ticket reporté dans le plan initial. Le code a été modifié le 02/11, sans test documenté. À valider avant de le considérer comme livré.

### I2-09 - Recherche sans résultat (reporté, code ajouté)
- **Modification** :
  - `vue/vueListeRestos.php` : message « Aucun restaurant ne correspond à votre recherche » si la liste est vide (commit `a369f49`, référencé #13).
- **Conclusion** :
  - Ticket reporté dans le plan initial. Le code a été ajouté, sans test documenté. À valider avant de le considérer comme livré.

## 6. Bilan

**Livré (code commité, tests à faire) :** I2-01, I2-04, I2-06, I2-07 (périmètre partiel), bonus I2-05. I2-03 est validé (section 5).

**Reporté :** I2-02, I2-10, I2-11, I2-12. I2-08 et I2-09 ont du code modifié hors plan, à valider avec le PO.

**Point d'attention (sécurité) :** le commit `883986f` place en dur dans `modele/dao/Bdd.class.php` les identifiants de connexion à la base de production. Ils restent visibles dans l'historique git. À faire : les sortir du code (variables d'environnement ou fichier de configuration non versionné) et changer le mot de passe.

## 7. Contributions

- [Toi] : 
- [Équipier] : 

## 8. Rétrospective

- Un point réussi : 
- Une difficulté :
