<?php
/**
 * --------------
 * vueRechercheResto
 * --------------
 * 
 * @version 07/2021 par NB : intégration couche modèle objet
 * 
 * Variables transmises par le contrôleur rechercheResto contenant les données à afficher : 
  ----------------------------------------------------------------------------------------  */
/** @var string $critere (nom, adresse, type, multi) = critere de filtrage */
/** @var string $nomR nom du restaurant recherché */
/** @var string $villeR nom du restaurant recherché */
/** @var string $cpR nom du restaurant recherché */
/** @var string $voieAdrR nom du restaurant recherché */
/** @var array $lesTypesCuisine tous les types de cuisine (critère multi) */
/** @var int[] $tabIdTC types de cuisine cochés */

?>

<h1>Recherche d'un restaurant</h1>
<form action="./?action=recherche&critere=<?= htmlspecialchars($critere, ENT_QUOTES, 'UTF-8') ?>" method="POST">


    <?php
    switch ($critere) {
        case "nom":
            ?>
            Recherche par nom : <br />
            <input type="text" name="nomR" placeholder="nom" value="<?= htmlspecialchars($nomR, ENT_QUOTES, 'UTF-8') ?>" /><br />
            <?php
            break;
        case "adresse":
            ?>
            Recherche par adresse : <br />
            <input type="text" name="villeR" placeholder="ville" value="<?= htmlspecialchars($villeR, ENT_QUOTES, 'UTF-8') ?>"/><br />
            <input type="text" name="cpR" placeholder="code postal" pattern="[0-9]{5}" inputmode="numeric" title="Le code postal doit contenir exactement cinq chiffres." value="<?= htmlspecialchars($cpR, ENT_QUOTES, 'UTF-8') ?>"/><br />
            <input type="text" name="voieAdrR" placeholder="rue" value="<?= htmlspecialchars($voieAdrR, ENT_QUOTES, 'UTF-8') ?>"/><br />
            <?php
            break;
        case "type":
            ?> 
             <br /><?php
            break;
        case "multi":
            ?>
            Recherche multi-critères<br />
            <input type="text" name="nomR" placeholder="nom du restaurant" value="<?= htmlspecialchars($nomR, ENT_QUOTES, 'UTF-8') ?>"/>
            <input type="text" name="voieAdrR" placeholder="rue" value="<?= htmlspecialchars($voieAdrR, ENT_QUOTES, 'UTF-8') ?>"/><br />
            <input type="text" name="cpR" placeholder="code postal" pattern="[0-9]{5}" inputmode="numeric" title="Le code postal doit contenir exactement cinq chiffres." value="<?= htmlspecialchars($cpR, ENT_QUOTES, 'UTF-8') ?>"/>
            <input type="text" name="villeR" placeholder="ville" value="<?= htmlspecialchars($villeR, ENT_QUOTES, 'UTF-8') ?>"/>
            <br />
            <fieldset>
                <legend>Types de cuisine (au moins un des choix)</legend>
                <?php foreach ($lesTypesCuisine as $unType) { ?>
                    <label>
                        <input type="checkbox" name="idTC[]" value="<?= $unType->getIdTC() ?>" <?= in_array($unType->getIdTC(), $tabIdTC, true) ? 'checked' : '' ?> />
                        <?= htmlspecialchars($unType->getLibelleTC(), ENT_QUOTES, 'UTF-8') ?>
                    </label>
                <?php } ?>
            </fieldset>
             <?php
            break;
    }
          ?>  
      
    
    <br /><br />
    <input type="submit" value="Rechercher" />
    <?php if ($critere === "multi") { ?>
        <a href="./?action=recherche&critere=multi">Réinitialiser</a>
    <?php } ?>

</form>