<?php

use modele\dao\Bdd;
use modele\dao\TypeCuisineDAO;

/**
 * Contrôleur listeTypesCuisine
 * Répertoire des types de cuisine (I3-06)
 *
 * Vue contrôlée : vueListeTypesCuisine
 */
Bdd::connecter();

// creation du menu burger
$menuBurger = array();
$menuBurger[] = Array("url" => "./?action=recherche&critere=nom", "label" => "Recherche par nom");
$menuBurger[] = Array("url" => "./?action=recherche&critere=adresse", "label" => "Recherche par adresse");
$menuBurger[] = Array("url" => "./?action=recherche&critere=multi", "label" => "Recherche multicritère");

$repertoire = TypeCuisineDAO::getAllAvecNbRestos();

$titre = "Types de cuisine";
require_once "$racine/vue/entete.html.php";
require_once "$racine/vue/vueListeTypesCuisine.php";
require_once "$racine/vue/pied.html.php";
