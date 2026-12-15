<?php
use modele\dao\Bdd;
use modele\dao\RestoDAO;
use modele\dao\TypeCuisineDAO;


/**
 * Contrôleur rechercheResto
 * Gère la recherche de restaurants par filtrage
 * 
 * Vues contrôlées : vueRechercheResto, vueListeRestos
 * Données GET : critere (nom, adresse, multi) = critere de filtrage
 *               idTC[] = types de cuisine (lien du répertoire, critère multi)
 * 
 * @version 07/2021 intégration couche modèle objet
 */

    
// creation du menu burger
$menuBurger = array();
$menuBurger[] = Array("url"=>"./?action=recherche&critere=nom","label"=>"Recherche par nom");
$menuBurger[] = Array("url"=>"./?action=recherche&critere=adresse","label"=>"Recherche par adresse");

$menuBurger[] = Array("url"=>"./?action=recherche&critere=multi","label"=>"Recherche multicritère");

// recuperation des donnees GET, POST, et SESSION
// critere de recherche par defaut : le nom
$critere = "nom";
if (isset($_GET["critere"]) && is_string($_GET["critere"])) {
    $critere = $_GET["critere"];
}

// les valeurs saisies sont nettoyées (trim) ; une valeur absente ou invalide devient une chaîne vide
$nomR = (isset($_POST["nomR"]) && is_string($_POST["nomR"])) ? trim($_POST["nomR"]) : "";
$voieAdrR = (isset($_POST["voieAdrR"]) && is_string($_POST["voieAdrR"])) ? trim($_POST["voieAdrR"]) : "";
$cpR = (isset($_POST["cpR"]) && is_string($_POST["cpR"])) ? trim($_POST["cpR"]) : "";
$villeR = (isset($_POST["villeR"]) && is_string($_POST["villeR"])) ? trim($_POST["villeR"]) : "";

// le code postal, s'il est renseigné, doit contenir exactement 5 chiffres
$codePostalValide = ($cpR === "" || preg_match('/\A[0-9]{5}\z/', $cpR) === 1);
$erreurCodePostal = in_array($critere, ['adresse', 'multi'], true) && !$codePostalValide;
if ($erreurCodePostal) {
    ajouterMessage("Le code postal doit contenir exactement cinq chiffres.");
}

// appel des fonctions permettant de recuperer les donnees utiles a l'affichage
Bdd::connecter();

// types de cuisine cochés : formulaire (POST) ou lien du répertoire (GET) ; seuls les identifiants présents en base sont acceptés
$lesTypesCuisine = array();
$tabIdTC = array();
$erreurTypeCuisine = false;
if ($critere === 'multi') {
    $lesTypesCuisine = TypeCuisineDAO::getAll();
    $idConnus = array_map(fn($unType) => (string) $unType->getIdTC(), $lesTypesCuisine);
    foreach ((array) ($_POST["idTC"] ?? $_GET["idTC"] ?? []) as $valeur) {
        if (in_array($valeur, $idConnus, true)) {
            $tabIdTC[] = (int) $valeur;
        } else {
            $erreurTypeCuisine = true;
        }
    }
    if ($erreurTypeCuisine) {
        ajouterMessage("Type de cuisine inconnu.");
    }
}
$erreurSaisie = $erreurCodePostal || $erreurTypeCuisine;
$rechercheLancee = !empty($_POST) || ($critere === 'multi' && isset($_GET["idTC"]));

$listeRestos = array();
if (!$erreurSaisie) {
    switch($critere){
        case 'nom':
            // recherche par nom
            $listeRestos = RestoDAO::getAllByNomR($nomR);
            break;
        case 'adresse':
            // recherche par adresse
            $listeRestos = RestoDAO::getAllByAdresse($voieAdrR, $cpR, $villeR);
            break;
        case 'multi':
            // recherche multi-critere : seuls les champs renseignés filtrent, combinés avec ET
            $listeRestos = RestoDAO::getAllMultiCriteres($nomR, $voieAdrR, $cpR, $villeR, $tabIdTC);
            break;
    }
}


// Construction de la vue
$titre = "Recherche d'un restaurant";
require_once "$racine/vue/entete.html.php";
// en multicritère, le formulaire reste affiché pour que les choix restent visibles
if ($critere === 'multi' || !$rechercheLancee || $erreurSaisie) {
    require_once "$racine/vue/vueRechercheResto.php";
}
if ($rechercheLancee && !$erreurSaisie) {
    // affichage des resultats de la recherche
    include "$racine/vue/vueListeRestos.php";
}
require_once "$racine/vue/pied.html.php";