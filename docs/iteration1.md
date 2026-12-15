# Itération 1 — Bilan de l’équipe [à compléter]

## Équipe et objectif

- Membres :
- Animateur du point d’équipe :
- Lien du dépôt / Milestone :
- Objectif à 18h :
- Répartition initiale :

## Point d’équipe

| Heure | Obstacle ou information | Décision | Qui agit ? |
| --- | --- | --- | --- |
| | | | |

## Installation

- Procédure : voir README.
- Vérification par chaque équipier :
- URL et preuve de lancement :
- Difficultés rencontrées et résolution :

## Tests fonctionnels

Renseigner l'attendu avant de conclure. Distinguer défaut du logiciel et problème d'environnement.

| Scénario | Action et données | Attendu | Observé | Conclusion / preuve |
| --- | --- | --- | --- | --- |
| Accueil | Ouvrir http://localhost:8000/ | La page d'accueil s'affiche avec une liste de restaurants | La page s'ouvre avec 4 restaurant d'affiché | l'accueil affiche bien 4 restaurants car le contrôleur appelle RestoDAO::getTop4() |
| Liste | Ouvrir http://localhost:8000/?action=liste | La page affiche tous les restaurants de la base resto2 | Une page s'affiche avec tout les restaurant | 11 restaurants affichés, ce qui correspond au nombre total d'enregistrements dans la table resto de resto2 |
| Fiche | Cliquer sur un restaurant depuis la liste | La fiche du restaurant s'affiche (adresse, photos, critiques), URL du type ?action=detail&idR=X | Image du restaurant avec descritption heure d'ouverture et adresse | la fiche récupère bien les infos détaillées d'un seul restaurant via son idR dans l'URL |
| Recherche, nom présent | Rechercher par nom un restaurant existant (ex : un nom vu dans la liste) | Le(s) restaurant(s) correspondant(s) s'affiche(nt) | le restaurant s'affiche bien | Les requetes sql fonctionne correctement |
| Recherche, nom absent | Rechercher par nom une chaîne qui n'existe pas (ex : "xyzabc123") | À vérifier : un message "aucun résultat" est-il affiché, ou la page reste-t-elle vide sans explication ? | Rien ne s'affiche | Aucune requête ne plante (la BDD répond bien) mais l'utilisateur ne reçoit aucun message quand la recherche ne trouve rien. vueListeRestos.php fait juste un foreach sur $listeRestos sans gérer le cas où le tableau est vide. |
| Action inconnue | Ouvrir http://localhost:8000/?action=blob | À vérifier : erreur affichée, ou redirection silencieuse vers l'accueil ? | Redirection sur la page d'accueil | Si une page n'existe pas nous sommes redirigé vers la page d'accueil |

## Parcours MVC

- Valeur de `$fichier` et justification : `listeRestos.php`. `controleurPrincipal($action)` fait correspondre l'action GET ("liste") à un nom de fichier contrôleur via un tableau associatif ($lesActions["liste"] = "listeRestos.php"), puis index.php fait `require_once "$racine/controleur/$fichier"`.
- Schéma (parcours de la requête pour action=liste) :
  Navigateur → index.php (contrôleur frontal)
  → controleurPrincipal("liste") retourne "listeRestos.php"
  → require controleur/listeRestos.php
    → Bdd::connecter()
    → RestoDAO::getAll() → exécute "SELECT * FROM resto" via PDO
    → retourne un tableau d'objets Resto
  → require vue/vueListeRestos.php (reçoit $listeRestos)
  → HTML généré → Navigateur
- Rôle des dossiers : modele/dao contient les requêtes SQL (PDO) et transforme les lignes en objets ; modele/metier contient les objets métier (propriétés + getters/setters) sans requête SQL ; vue affiche le HTML à partir des variables reçues, sans logique métier.
- Méthode, SQL et variable de la vue : `RestoDAO::getAll()`, requête `SELECT * FROM resto`, variable reçue par la vue : `$listeRestos` (tableau d'objets Resto)
- Chargement automatique : aucun `require` explicite dans les contrôleurs (juste `use modele\dao\RestoDAO;`). C'est `includes/autoload.inc.php` qui gère ça via `spl_autoload_register()` : la fonction `chargeurBaseEspacesDeNoms()` convertit automatiquement le namespace de la classe (ex: modele\dao\RestoDAO) en chemin de fichier (modele/dao/RestoDAO.class.php) qu'elle inclut.
- Observations ciblées du DAO et comparaison avec la base : `tests/dao/testRestoDAO.php` retourne 11 restaurants via `getAll()`, ce qui correspond au nombre de lignes dans la table `resto` de `resto2` (phpMyAdmin). `getOneById(6)` retourne un objet Resto correspondant à l'enregistrement idR=6 dans la table.

## Données

| Table | Clé primaire | Clés étrangères et tables visées |
| --- | --- | --- |
| utilisateur | | |
| resto | | |
| aimer | | |
| critiquer | | |

- Explication des relations :
- Résultat de `sql/iteration1_requetes.sql` et commentaire :
- Comparaison resto1 / resto2 et intérêt des contraintes :

## Première contribution

- Issue / branche / MR :
- Auteur / relecteur :

| Page | Résultat attendu | Résultat observé | Testé par |
| --- | --- | --- | --- |
| Accueil | | | |
| Liste | | | |
| Fiche | | | |

## Livraison et rétrospective

- Résultats démontrables :
- Anomalies reproduites et liens vers les Issues :
- Reste à faire :
- Tag / Release :
- Capture Git Graph commentée :
- Un point positif :
- Une difficulté :
- Une amélioration concrète pour la prochaine séance :

## Approfondissement facultatif

À compléter uniquement si réalisé : script séparé, contrôles avant/après et preuves.
