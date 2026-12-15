<?php
/** @var Resto $unResto restaurant dont on affiche les types de cuisine */
$lesTypesCuisine = $unResto->getLesTypesCuisine();
?>
<?php if (count($lesTypesCuisine) === 0) { ?>
    <p class="typesCuisine">Type de cuisine non renseigné</p>
<?php } else { ?>
    <ul class="typesCuisine" aria-label="Types de cuisine">
        <?php foreach ($lesTypesCuisine as $unType) { ?>
            <li class="tag"><?= htmlspecialchars($unType->getLibelleTC(), ENT_QUOTES, 'UTF-8') ?></li>
        <?php } ?>
    </ul>
<?php } ?>
