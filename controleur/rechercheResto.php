<?php
use modele\dao\Bdd;
use modele\dao\RestoDAO;


/**
 * Contrôleur rechercheResto
 * Gère la recherche de restaurants par filtrage
 * 
 * Vues contrôlées : vueRechercheResto, vueListeRestos
 * Données GET : critere (nom, adresse, multi) = critere de filtrage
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
if (isset($_GET["critere"])) {
    $critere = $_GET["critere"];
}

$nomR="";
if (isset($_POST["nomR"])){
    $nomR = $_POST["nomR"];
}

$voieAdrR="";
if (isset($_POST["voieAdrR"])){
    $voieAdrR = $_POST["voieAdrR"];
}

$cpR="";
if (isset($_POST["cpR"])){
    $cpR = $_POST["cpR"];
}

$villeR="";
if (isset($_POST["villeR"])){
    $villeR = $_POST["villeR"];
}

$tabIdTC = array();
if(isset($_POST["tabIdTC"])){
    $tabIdTC = $_POST["tabIdTC"];
}


$codePostalValide = is_string($cpR) && ($cpR === "" || preg_match('/\A[0-9]{5}\z/', $cpR) === 1);
$erreurCodePostal = in_array($critere, ['adresse', 'multi'], true) && !$codePostalValide;
if ($erreurCodePostal) {
    ajouterMessage("Le code postal doit contenir exactement cinq chiffres.");
    if (!is_string($cpR)) {
        $cpR = "";
    }
}

// appel des fonctions permettant de recuperer les donnees utiles a l'affichage
if (!$erreurCodePostal) {
    Bdd::connecter();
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
            // recherche multi-critere
            $listeRestos = RestoDAO::getAllMultiCriteres($nomR,$voieAdrR, $cpR, $villeR,$tabIdTC);
            break;

    }
}




// Construction de la vue
$titre = "Recherche d'un restaurant";
require_once "$racine/vue/entete.html.php";
if (empty($_POST) || $erreurCodePostal) {
    require_once "$racine/vue/vueRechercheResto.php";    
}else{    
    // affichage des resultats de la recherche
    include "$racine/vue/vueListeRestos.php";
}
require_once "$racine/vue/pied.html.php";



