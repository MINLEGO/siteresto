<?php
/**
 * --------------
 * vueListeRestos
 * --------------
 * 
 * @version 07/2021 par NB : intégration couche modèle objet
 * @version 09/2021 par NC : remplace vueResultRecherche
* 
 * Variables transmises par le contrôleur listeRestos ou rechercheresto contenant les données à afficher : 
  ---------------------------------------------------------------------------------------- */
/** @var array $listeRestos les restaurants filtrés */
/**
 * Variables supplémentaires :  
  ------------------------- */
/** @var Resto $unResto */
/** @var array $lesPhotos */
/** @var Photo $unePhoto */

?>
<h1>Liste des restaurants</h1>

<?php
if (count($listeRestos) === 0) {
    echo "<p>Aucun restaurant ne correspond à votre recherche</p>";
}
foreach ($listeRestos as $unResto) {
    
    $lesPhotos = $unResto->getLesPhotos();
    ?>
    <div class="card">
        <div class="photoCard">
            <?php
            if (count($lesPhotos) > 0) {
                $unePhoto = $lesPhotos[0];
                ?>
                <img src="photos/<?= h($unePhoto->getCheminP()) ?>" alt="photo du restaurant" />
                <?php
            }
            ?>

        </div>
        <div class="descrCard">
            <a href="./?action=detail&idR=<?= $unResto->getIdR() ?>"><?= h($unResto->getNomR()) ?></a>
            <br />
            <?= h($unResto->getNumAdr()) ?>
            <?= h($unResto->getVoieAdr()) ?>
            <br />
            <?= h($unResto->getCpR()) ?>
            <?= h($unResto->getVilleR()) ?>
            <?php include __DIR__ . '/vueTypesCuisine.php'; ?>
        </div>
       
    </div>
    <?php
}
?>
