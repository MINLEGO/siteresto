<?php
/** @var array $repertoire tableau de ['type' => TypeCuisine, 'nbRestos' => int] */
?>
<h1>Types de cuisine</h1>

<ul>
    <?php foreach ($repertoire as $ligne) { ?>
        <?php
        $libelle = htmlspecialchars($ligne['type']->getLibelleTC(), ENT_QUOTES, 'UTF-8');
        $nb = $ligne['nbRestos'];
        ?>
        <li>
            <?php if ($nb > 0) { ?>
                <a href="./?action=recherche&critere=multi&idTC[]=<?= $ligne['type']->getIdTC() ?>"><?= $libelle ?></a>
            <?php } else { ?>
                <?= $libelle ?>
            <?php } ?>
            : <?= $nb ?> restaurant<?= $nb > 1 ? 's' : '' ?>
        </li>
    <?php } ?>
</ul>
