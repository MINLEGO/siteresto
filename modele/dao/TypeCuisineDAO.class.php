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
     * Tous les types de cuisine, triés par libellé
     * @return array tableau d'objets TypeCuisine
     * @throws Exception
     */
    public static function getAll(): array {
        $lesObjets = array();
        try {
            $stmt = Bdd::getConnexion()->query("SELECT idTC, libelleTC FROM typeCuisine ORDER BY libelleTC");
            while ($enreg = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $lesObjets[] = new TypeCuisine($enreg['idTC'], $enreg['libelleTC']);
            }
        } catch (PDOException $e) {
            throw new Exception("Erreur dans la méthode " . get_called_class() . "::getAll : <br/>" . $e->getMessage());
        }
        return $lesObjets;
    }

    /**
     * Répertoire : chaque type avec son nombre de restaurants, trié par libellé
     * @return array tableau de ['type' => TypeCuisine, 'nbRestos' => int]
     * @throws Exception
     */
    public static function getAllAvecNbRestos(): array {
        $repertoire = array();
        try {
            // LEFT JOIN : un type sans restaurant est conservé avec 0 ; (idR, idTC) est unique, donc pas de double compte
            $requete = "SELECT t.idTC, t.libelleTC, COUNT(p.idR) AS nbRestos FROM typeCuisine t "
                    . "LEFT JOIN proposer p ON p.idTC = t.idTC "
                    . "GROUP BY t.idTC, t.libelleTC ORDER BY t.libelleTC";
            $stmt = Bdd::getConnexion()->query($requete);
            while ($enreg = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $repertoire[] = ['type' => new TypeCuisine($enreg['idTC'], $enreg['libelleTC']), 'nbRestos' => (int) $enreg['nbRestos']];
            }
        } catch (PDOException $e) {
            throw new Exception("Erreur dans la méthode " . get_called_class() . "::getAllAvecNbRestos : <br/>" . $e->getMessage());
        }
        return $repertoire;
    }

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
