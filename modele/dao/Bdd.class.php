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
     * @var string Login utilisateur de la BDD
     */
    private string $login;
    private string $mdp;
    private string $bd;
    private string $serveur;

    public static function get_credentials() : array {
        // Hébergement (Coolify) : les variables d'environnement priment
        if (getenv('DB_HOST')) {
            return [
                'login' => (string) getenv('DB_USER'),
                'mdp' => (string) getenv('DB_PASSWORD'),
                'bd' => (string) getenv('DB_NAME'),
                'serveur' => getenv('DB_HOST'),
            ];
        }
        /**
     * @var bool Indique si on est en local
     */
    $isLocal = in_array($_SERVER['HTTP_HOST'] ?? '', [
        'localhost',
        '127.0.0.1',
        'localhost:8000',
        'localhost:3000',
    ]);
    /**
     * @var string Login utilisateur de la BDD
     */
    if ($isLocal) {
        $login = "resto_util";   // login utilisateur de la BDD
        $mdp = "secret";         // mdp  utilisateur de la BDD
        $bd = "resto2";          // nom de la BDD
        $serveur = "localhost";  // nom de domaine du serveur de BDD
    } else {
        $login = "2slamp1eq6_resto_login";   // login utilisateur de la BDD
        $mdp = "cAJoeeGi7UE7";         // mdp  utilisateur de la BDD
        $bd = "2slamp1eq6_resto2";          // nom de la BDD
        $serveur = "10.15.253.248";  // nom de domaine du serveur de BDD
    }
        return [
            'login' => $login,
            'mdp' => $mdp,
            'bd' => $bd,
            'serveur' => $serveur
        ];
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
