<?php

/**
 * Contrôleur affiché lorsqu'une action demandée n'existe pas.
 */

$titre = "Action inconnue - Resto.fr";

require_once "$racine/vue/entete.html.php";
?>

<h1>Action inconnue</h1>

<p>
    L'action demandée n'existe pas ou n'est plus disponible.
</p>

<p>
    <a href="./">Retour à l'accueil</a>
</p>

<?php
require_once "$racine/vue/pied.html.php";
?>