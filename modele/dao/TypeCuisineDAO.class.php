<?php

namespace modele\dao;

use modele\metier\TypeCuisine;
use PDO;
use PDOException;
use Exception;

/**
 * Accès aux types de cuisine (tables typeCuisine et proposer)
 */
class TypeCuisineDAO {

    /**
     * Types de cuisine proposés par un restaurant, triés par libellé
     * @param int $idR
     * @return array tableau d'objets TypeCuisine, vide si aucun type n'est renseigné
     * @throws Exception
     */
    public static function getAllByResto(int $idR): array {
        $lesObjets = array();
        try {
            $requete = "SELECT t.idTC, t.libelleTC FROM typeCuisine t "
                    . "INNER JOIN proposer p ON p.idTC = t.idTC "
                    . "WHERE p.idR = :idR ORDER BY t.libelleTC";
            $stmt = Bdd::getConnexion()->prepare($requete);
            $stmt->bindParam(':idR', $idR, PDO::PARAM_INT);
            $stmt->execute();
            while ($enreg = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $lesObjets[] = new TypeCuisine($enreg['idTC'], $enreg['libelleTC']);
            }
        } catch (PDOException $e) {
            throw new Exception("Erreur dans la méthode " . get_called_class() . "::getAllByResto : <br/>" . $e->getMessage());
        }
        return $lesObjets;
    }

}
