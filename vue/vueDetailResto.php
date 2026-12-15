<?php
/**
 * --------------
 * vueDetailResto
 * --------------
 * 
 * @version 07/2021 par NB : intégration couche modèle objet
 * @version 11/2026 I2-04 : affichage de la note moyenne numérique
 * 
 * Variables transmises par le contrôleur detailResto contenant les données à afficher : 
  ---------------------------------------------------------------------------------------- */
/** @var Resto  $unResto restaurant à afficher */
/** @var array $lesPhotos  */
/** @var float $noteMoy note moyenne arrondie à l'entier (sert à choisir les icônes) */
/** @var float|null $noteMoyAffichee note moyenne avec 1 décimale, null si aucune note */
/** @var int $idU  */
/** @var string $mailU  */
/** @var bool $aimer  */
/** @var array $critiques  */
/** @var Critique $maCritique  */
/** @var string $monCommentaire */
/**
 * Variables supplémentaires :  
  ------------------------- */

/** @var Photo $laPhoto */
/** @var Critique $uneCritique */
?>

<h1><?= h($unResto->getNomR()) ?>

    <?php if ($aimer != false) { ?>
        <a href="./?action=aimer&idR=<?= $unResto->getIdR(); ?>" ><img class="aimer" src="images/aime.png" alt="j'aime ce restaurant"></a>
    <?php } else { ?>
        <a href="./?action=aimer&idR=<?= $unResto->getIdR(); ?>" ><img class="aimer" src="images/aimepas.png" alt="je n'aime pas encore ce restaurant"></a>
    <?php } ?>

</h1>

<span id="note">
    <?php for ($i = 1; $i <= 5; $i++) { ?>
        <a class="aimer" href="./?action=noter&note=<?= $i ?>&idR=<?= $unResto->getIdR(); ?>" >
            <?php if ($i <= $noteMoy) { ?>
                <img class="note" src="images/like.png" alt="">
            <?php } else {
                ?>
                <img class="note" src="images/neutre.png" alt="line neutre">
            <?php } ?>
        </a>
    <?php } ?>

    <?php if (!is_null($noteMoyAffichee)) { ?>
        <span id="noteMoyenne"><?= str_replace('.', ',', (string) $noteMoyAffichee) ?>/5</span>
    <?php } else { ?>
        <span id="noteMoyenne">Aucune note pour le moment</span>
    <?php } ?>
</span>

<?php include __DIR__ . '/vueTypesCuisine.php'; ?>

<p id="principal">
    <?php
    if (count($lesPhotos) > 0) {
        $laPhoto = $lesPhotos[0]; // photo principale = la première de la liste
        ?>
        <img src="photos/<?= h($laPhoto->getCheminP()) ?>" alt="photo du restaurant" />
    <?php } ?>
    <br />
    <?= h($unResto->getDescR()) ?>
</p>
<h2 id="adresse">
    Adresse
</h2>
<p>
    <?= h($unResto->getNumAdr()) ?>
    <?= h($unResto->getVoieAdr()) ?><br />
    <?= h($unResto->getCpR()) ?>
    <?= h($unResto->getVilleR()) ?>

</p>

<h2 id="photos">
    Photos
</h2>
<ul id="galerie">
    <?php
    foreach ($lesPhotos as $laPhoto) {
        ?>
        <li> <img class="galerie" src="photos/<?= h($laPhoto->getCheminP()) ?>" alt="" /></li>
        <?php
    }
    ?>

</ul>

<h2 id="horaires">
    Horaires
</h2> 
<?= h($unResto->getHorairesR()) ?>


<h2 id="crit">Critiques</h2>

<ul id="critiques">
    <?php
    foreach ($critiques as $uneCritique) {
        ?>
        <li>
            <span>
                <?= h($uneCritique->getLeUtilisateur()->getPseudoU()) ?> 
                <?php
                // Si la critique est émise par l'utilisteur actuellement connecté
                if ($uneCritique->getLeUtilisateur()->getIdU() == $idU) {
                    // Il doit pouvoir la supprimer
                    ?>
                    <a href='./?action=supprimerCritique&idR=<?= $unResto->getIdR(); ?>'>Supprimer</a>
                <?php } ?>
            </span>
            <div>
                <span>
                    <?php
                    // Si une note a été émise
                    if ($uneCritique->getNote()) {
                        // L'afficher
                        ?>
                        <?= $uneCritique->getNote() ?>/5
                        <?php
                    }
                    ?>
                </span>
                <span><?= h($uneCritique->getCommentaire()) ?> </span>
            </div>

        </li>
    <?php } ?>

</ul>

<?php
if ($mailU) {
    ?>
    <form action="./?action=commenter&idR=<?= $unResto->getIdR(); ?>" method="POST">
        <textarea id="commentaireForm" name="commentaire"><?= h($monCommentaire) ?></textarea><br />
        <input type="submit" value="Enregistrer le commentaire" />
    </form>

    <?php
}
?>