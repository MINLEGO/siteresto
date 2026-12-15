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
| I2-01 | #? | Action inconnue | S | Haute | [Toi] | À faire |
| I2-03 | #8 | Classement accueil | S/M | Haute | [Toi] | En cours |
| I2-04 | #? | Moyenne sur fiche | S | | [Toi] | À faire |
| I2-07 | #? | Requêtes préparées (connexion) | S/M | | [Équipier] | À faire |
| I2-06 | #? | Email déjà inscrit | S | | [Équipier] | À faire |

**Ticket bonus (seulement si le temps le permet) :**

| Repère | Issue GitLab | Besoin | Taille | Priorité validée | Responsable | Statut |
|---|---|---|---|---|---|---|
| I2-05 | #? | Code postal | S | | À définir | Bonus |

**Reportés (restent ouverts dans le backlog, à confirmer avec le PO) :**
- I2-02 Hachage des mots de passe : migration des comptes existants trop risquée pour le temps disponible
- I2-08 Recherche multicritère
- I2-09 Recherche sans résultat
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
- I2-04 : une décimale
- I2-01 : message affiché dans une page dédiée avec lien vers l'accueil

## 4. Décisions et ajustements datés

| Date | Décision / arbitrage | Raison | Effet sur l'objectif |
|---|---|---|---|
| 05/10/2026 | Périmètre initial proposé au PO | Cadrage des 8h de cours | Sélection de 5 tickets prioritaires |
| 12/10/2026 | Départage des égalités sur I2-03 par nom croissant | Assurer un ordre d'affichage stable et déterministe | Conforme aux critères d'acceptation |

## 5. Suivi par ticket

Pour chaque ticket : lien vers l'Issue, scénario de reproduction et résultat attendu, cause et localisation, solution et justification, tests (données, résultats, conclusion).

### I2-01 - Action inconnue (Issue #?)
- Reproduction : 
- Cause / localisation : 
- Solution : 
- Tests : 
- Conclusion : 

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

## 6. Bilan

**Livré :** 

**Reporté :** 

## 7. Contributions

- [Toi] : 
- [Équipier] : 

## 8. Rétrospective

- Un point réussi : 
- Une difficulté :