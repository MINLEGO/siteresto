<?php
namespace modele\dao;
use \PDO;
//use \PDOException;

/**
 * Description of Bdd
 * Classe de type "Singleton" de connexion à la base de données
 * @author N. Bourgeois
 * @version 2021 
 */


class Bdd {

    /**
     * @var PDO Objet de type PDO, dépositaire de la connexion courante à la BDD
     */
    private static ?PDO $pdo=null;

    /**
     * Identifiants de connexion, jamais écrits dans le code versionné :
     * variables d'environnement (hébergement), sinon fichier config.local.php (non versionné)
     * @return array clés login, mdp, bd, serveur
     * @throws \Exception si aucune configuration n'est disponible
     */
    public static function get_credentials() : array {
        if (getenv('DB_HOST')) {
            return [
                'login' => (string) getenv('DB_USER'),
                'mdp' => (string) getenv('DB_PASSWORD'),
                'bd' => (string) getenv('DB_NAME'),
                'serveur' => getenv('DB_HOST'),
            ];
        }
        $fichier = __DIR__ . '/../../config.local.php';
        if (!is_file($fichier)) {
            throw new \Exception("Base de données non configurée : voir le README, section « Contrôler la connexion »");
        }
        return require $fichier;
    }

    /**
     * @var array Options de configuration de la connexion PDO
     */
    static $pdoOptions = array  (
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"   // pour récupérer les données en UTF8
        ,PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION        // permet la gestion des exceptions
        //,PDO::ATTR_CASE => PDO::CASE_UPPER                   // pour compatibilité avec Oracle database (noms de champs trancrits en majuscules)
                                        );

    /**
     * Crée un objet de type PDO et ouvre la connexion 
     * @return \PDO un objet de type PDO pour accéder à la base de données
     * @throws PDOException
     */
    public static function connecter() : ?PDO  {
        $credentials = self::get_credentials();
        // on ne crée une connexion que si elle n'existe pas déjà ...
        if (is_null(self::$pdo)) {
                // instanciation d'un objet de connexion PDO
                self::$pdo = new PDO("mysql:host=".$credentials['serveur'].";dbname=".$credentials['bd'], $credentials['login'], $credentials['mdp'], self::$pdoOptions);
        }
        return self::$pdo;
    }

    public static function deconnecter() : void {
        self::$pdo = null;
    }

    /**
     * Accesseur
     * @return PDO objet d'accès à la BDD ou bien null
     */
    public static function getConnexion() : ?PDO {
        return self::$pdo;
    }

    public static function estConnecte() : bool {
        return !is_null(self::$pdo);
    }

}
