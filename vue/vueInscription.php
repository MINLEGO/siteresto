<?php
/**
 * --------------
 * vueInscription
 * --------------
 * 
 * Variables transmises par le contrôleur inscription contenant les données à afficher : 
  ----------------------------------------------------------------------------------------  */
/** @var string $msg  message de vérification du formulaire*/
?>
<h1>Inscription</h1>
<form action="./?action=inscription" method="POST">

    <input type="text" name="mailU" placeholder="Email de connexion" value="<?= htmlspecialchars(is_string($_POST['mailU'] ?? null) ? $_POST['mailU'] : '', ENT_QUOTES, 'UTF-8') ?>" /><br />
    <input type="password" name="mdpU" placeholder="Mot de passe" value="<?= htmlspecialchars(is_string($_POST['mdpU'] ?? null) ? $_POST['mdpU'] : '', ENT_QUOTES, 'UTF-8') ?>" /><br />
    <input type="text" name="pseudoU" placeholder="Pseudo" value="<?= htmlspecialchars(is_string($_POST['pseudoU'] ?? null) ? $_POST['pseudoU'] : '', ENT_QUOTES, 'UTF-8') ?>" /><br />

    <input type="submit" value="S'inscrire" />

</form>
