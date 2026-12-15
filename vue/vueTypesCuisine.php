<?php
/** @var Resto $unResto restaurant dont on affiche les types de cuisine */
$lesTypesDuResto = $unResto->getLesTypesCuisine();
?>
<?php if (count($lesTypesDuResto) === 0) { ?>
    <p class="typesCuisine">Type de cuisine non renseigné</p>
<?php } else { ?>
    <ul class="typesCuisine" aria-label="Types de cuisine">
        <?php foreach ($lesTypesDuResto as $unType) { ?>
            <li class="tag"><?= htmlspecialchars($unType->getLibelleTC(), ENT_QUOTES, 'UTF-8') ?></li>
        <?php } ?>
    </ul>
<?php } ?>
