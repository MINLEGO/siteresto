<?php
// Test en lecture seule (I3), à lancer après la migration : php tests/dao/testTypeCuisineDAO.php
use modele\dao\Bdd;
use modele\dao\RestoDAO;
use modele\dao\TypeCuisineDAO;

require_once __DIR__ . '/../../includes/autoload.inc.php';

function verifier(bool $condition, string $libelle): void {
    echo ($condition ? "OK    " : "ECHEC ") . $libelle . PHP_EOL;
    if (!$condition) {
        exit(1);
    }
}

function idsRestos(array $lesIdTC = []): array {
    $ids = array_map(fn($r) => $r->getIdR(), RestoDAO::getAllMultiCriteres("", "", "", "", $lesIdTC));
    sort($ids);
    return $ids;
}

Bdd::connecter();

$tous = RestoDAO::getAll();
foreach ($tous as $unResto) {
    $idTC = array_map(fn($t) => $t->getIdTC(), $unResto->getLesTypesCuisine());
    verifier($idTC === array_unique($idTC), "restaurant {$unResto->getIdR()} : types sans doublon");
}
verifier(count(idsRestos()) === count($tous), "sans filtre : tous les restaurants, avec ou sans type");

$repertoire = TypeCuisineDAO::getAllAvecNbRestos();
verifier(count($repertoire) === count(TypeCuisineDAO::getAll()), "répertoire : tous les types, même sans restaurant");
foreach ($repertoire as $ligne) {
    $idTC = $ligne['type']->getIdTC();
    verifier(count(idsRestos([$idTC])) === $ligne['nbRestos'], "type $idTC : compteur = liste filtrée ({$ligne['nbRestos']})");
}

// « au moins une » : le filtre sur deux types est l'union des deux filtres, sans doublon
foreach ($repertoire as $a) {
    foreach ($repertoire as $b) {
        $idA = $a['type']->getIdTC();
        $idB = $b['type']->getIdTC();
        $union = array_values(array_unique(array_merge(idsRestos([$idA]), idsRestos([$idB]))));
        sort($union);
        if (idsRestos([$idA, $idB]) !== $union) {
            verifier(false, "union des types $idA et $idB");
        }
    }
}
verifier(true, "filtre sur plusieurs types = union, sans doublon");

$top = array_map(fn($r) => $r->getIdR(), RestoDAO::getTop4());
verifier($top === array_unique($top), "top 4 : aucun restaurant répété");
