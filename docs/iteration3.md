# R3st0.fr - Itération 3 : types de cuisine

## 1. Objectif et périmètre

**Objectif :** « En tant que visiteur, je consulte les types de cuisine de chaque restaurant et je m'en sers pour chercher, afin de faciliter mon choix. »

| Repère | Besoin | État |
|---|---|---|
| I3-01 | Types de cuisine sur la fiche | Codé et testé en local |
| I3-02 | Types de cuisine dans la liste et les résultats de recherche | Codé et testé en local |
| I3-03 | Types de cuisine sur l'accueil | Codé et testé en local |
| I3-04 | Filtrer par un type de cuisine | Codé et testé en local |
| I3-05 | Combiner plusieurs types de cuisine | Codé et testé en local |
| I3-06 | Répertoire des types de cuisine | Codé et testé en local |

Restent à faire : relecture par un équipier, MR vers `dev`, version (tag `v0.3.0`, Release) et déploiement.

## 2. Règles retenues (à confirmer avec le Product Owner)

| Question du sujet | Choix appliqué |
|---|---|
| I3-05 : « au moins une » ou « toutes » ? | **Au moins une** des cuisines cochées |
| Aucun type renseigné | « Type de cuisine non renseigné », le restaurant reste visible |
| Présentation | Toutes les étiquettes, sur la fiche, la liste, les résultats et l'accueil |
| Place du filtre | Recherche multicritère, combiné en ET avec nom, rue, code postal et ville |
| Identifiant inconnu ou mal formé | Message « Type de cuisine inconnu. », aucune recherche |
| Accès au répertoire | Menu principal « Cuisines », tri alphabétique |
| Type sans restaurant | Affiché avec 0, sans lien |

## 3. Modèle relationnel

```
resto (idR, nomR, ...)
typeCuisine (idTC, libelleTC)          libelleTC unique
proposer (#idR, #idTC)                 clé primaire (idR, idTC)
```

Relation plusieurs à plusieurs : un restaurant propose zéro, un ou plusieurs types, et un type concerne plusieurs restaurants. La table d'association `proposer` est donc nécessaire. Sa clé primaire composée interdit une association en double ; ses deux clés étrangères interdisent de référencer un restaurant ou un type inexistant.

## 4. Mise à jour de la base

Ordre **obligatoire** : migrer la base avant de mettre le nouveau code en ligne (sinon les pages qui lisent les restaurants échouent).

1. Sauvegarder la base et le code déployé, hors du répertoire public.
2. `sql/iteration3_migration.sql` : tables et 11 types.
3. Facultatif, démonstration seulement : `sql/iteration3_donnees_demo.sql` (associations **inventées**, à ne pas présenter comme des informations réelles).

Les deux scripts sont relançables : rien n'est dupliqué ni supprimé.

Retour arrière : restaurer ensemble l'ancien code et la sauvegarde. L'ancien code fonctionne aussi avec les nouvelles tables, qu'il ignore.

## 5. Code

| Couche | Fichiers |
|---|---|
| Modèle | `TypeCuisine`, `TypeCuisineDAO`, `Resto::getLesTypesCuisine()`, `RestoDAO::getAllMultiCriteres()` |
| Contrôleurs | `rechercheResto.php`, `listeTypesCuisine.php` |
| Vues | `vueTypesCuisine.php` (fragment commun), `vueListeTypesCuisine.php`, `vueRechercheResto.php` |

Les types sont chargés par restaurant, sans jointure dans `getTop4()` : les moyennes et le classement ne changent pas.

## 6. Tests

Base temporaire MariaDB (XAMPP), PHP 8.2.12, le 14/12/2026.

| Test | Résultat |
|---|---|
| Migration lancée deux fois : restaurants, comptes, avis, favoris, photos | Inchangés (11, 7, 19, 16, 14) |
| Association en double, restaurant 999, type 999 | Refusés par MariaDB |
| Fiche sans type, avec plusieurs types | Texte « non renseigné » ou étiquettes |
| Cartes de la liste avec trois types | Pas de débordement |
| Japonaise seule + Bordeaux | Sapporo |
| Vegan + Bordeaux, type sans restaurant | Message « Aucun restaurant » |
| Aucun critère | Les 11 restaurants |
| `idTC=abc`, `999`, `2 OR 1=1`, tableau imbriqué | Message, aucune erreur SQL |
| Cas pratique A japonaise, B vegan, C les deux, D aucun | A, B, C ; 2 restaurants pour chaque type |
| `php tests/dao/testTypeCuisineDAO.php` | Tous les contrôles OK |

Non testé : serveur distant, parcours avec un compte connecté, affichage à 360 px.

## 7. Limites connues

- Pas d'interface d'administration des types (non demandée).
- Les types sont lus par une requête par restaurant, comme les photos et les critiques : à regrouper si le nombre de restaurants augmente fortement.
- Sur les listes, la mention d'équipe du pied de page se place à côté des cartes (comportement antérieur à l'itération).

## 8. À compléter par l'équipe

- Réponses et date de l'arbitrage du Product Owner :
- Points d'équipe et blocages :
- Contributions de chacun :
- Relecteur et remarques :
- URL et version déployée :
- Rétrospective :
