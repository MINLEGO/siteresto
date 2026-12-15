<?php

use modele\dao\UtilisateurDAO;

/* * ******************************************************************
 * Fonctions de gestion de l'authentification à l'aide des sessions
 * 
 * @version 07/2021 par NB : intégration couche modèle objet
 * 
 * ******************************************************************* */

/**
 * Authentifier un utilisateur et ouvrir sa session
 * @param string $mailU adresse mail de connexion saisie par l'utilisateur
 * @param string $mdpU  mot de passe saisi par l'utilisateur
 */
function login(string $mailU, string $mdpU): void {
    if (!isset($_SESSION)) {
        session_start();
    }
    // Rechercher les données relatives à cet utilisateur
    $util = UtilisateurDAO::getOneByMail($mailU);
    // password_verify() reconnaît aussi les anciennes empreintes crypt()
    if (is_null($util) || !password_verify($mdpU, (string) $util->getMdpU())) {
        return;
    }
    $idU = $util->getIdU();
    $mdpBD = $util->getMdpU();

    // Migration à la connexion : l'empreinte est recalculée, l'identifiant, les avis et les favoris ne changent pas
    if (password_needs_rehash($mdpBD, PASSWORD_DEFAULT)) {
        try {
            if (UtilisateurDAO::updateMdp($idU, $mdpU)) {
                $mdpBD = UtilisateurDAO::getOneById($idU)->getMdpU();
            }
        } catch (Exception $e) {
            // la connexion reste possible avec l'ancienne empreinte (ex. : base non migrée)
            error_log("Migration du mot de passe : " . $e->getMessage());
        }
    }

    session_regenerate_id(true);    // nouvel identifiant de session : empêche la fixation de session
    $_SESSION["idU"] = $idU;        // la clef est idU désormais
    $_SESSION["mailU"] = $mailU;
    $_SESSION["mdpU"] = $mdpBD;     // doit suivre la nouvelle empreinte, sinon isLoggedOn() déconnecte
}

/**
 * Fermeture de la session de connexion
 * @return void
 */
function logout(): void {
    if (!isset($_SESSION)) {
        session_start();
    }
    unset($_SESSION["idU"]);
    unset($_SESSION["mailU"]);
    unset($_SESSION["mdpU"]);
}

/**
 * Identité de l'utilisateur connecté
 * @return string mail de l'utilisateur connecté ou "" si aucun
 */
function getMailULoggedOn(): string {
    if (isLoggedOn()) {
        $ret = $_SESSION["mailU"];
    } else {
        $ret = "";
    }
    return $ret;
}

/**
 * Identité de l'utilisateur connecté
 * @return int id de l'utilisateur connecté ou 0 si aucun
 */
function getIdULoggedOn(): int {
    if (isLoggedOn()) {
        $ret = intval($_SESSION["idU"]);
    } else {
        $ret = 0;
    }
    return $ret;
}

/**
 * Vérifie si l'utilisateur courant ($util) est bien connecté
 * @return bool = true s'il est bien connecté ; =false sinon
 */
function isLoggedOn(): bool {
    if (!isset($_SESSION)) {
        session_start();
    }
    $ret = false;

    if (isset($_SESSION["idU"], $_SESSION["mailU"], $_SESSION["mdpU"])) {
        $util = UtilisateurDAO::getOneById($_SESSION["idU"]);
        if (!is_null($util) && $util->getMailU() === $_SESSION["mailU"] && $util->getMdpU() === $_SESSION["mdpU"]) {
            $ret = true;
        } else {
            logout();   // compte supprimé ou modifié : la session périmée est effacée
        }
    }
    return $ret;
}
