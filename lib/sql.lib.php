<?php

// Constante qui dépendent de chaque projet et qui doivent être secrete
// Donc : il faut les placer en dehors du chemin du site web
// Il faut apprendre comment faire ca par nous même un jour 

const HOTE = "db";
const UTIL = "teetim";
const MDP ="teetim";
const BD = "teetim";
    //Librairie de code pour manipuler les données relationnelles
    function connexion(){
        $dsn = "mysql:host=".HOTE. ";dbname=".BD.";charset=utf8mb4";
        return new PDO($dsn, UTIL, MDP, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_SILENT,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ
        ]);
    }

    /** Soumet une requête paramétré au servur bd (base de donée)
     * @param PDO $cnc Onjet de connexion
     * @param string Chaine contenant une comancr Sql
     * @param array Tableau contenant les valeurs de remplacent dams la requêtr sq;+
     */

    function requete($cnx, $req, $param=[]){
        $stmt = $cnx ->prepare($req);
        if($stmt === false){
            return false;
        }
        return $stmt->execute($param) ? $stmt : false;


    }

     /** Soumet une requête paramétré au servur bd (base de donée)
     * @param PDO $cnc Onjet de connexion
     * @param string Chaine contenant une comancr Sql
     * @param array Tableau contenant les valeurs de remplacent dams la requêtr sq;
     * @return
     */

    function creer($cnx, $req, $param=[]){
        $res = requete($cnx, $req, $param);
        if($res === false){
            return false;
        }
        return $cnx->lastInsertId();

    }

    function lire($cnx, $req, $param=[]){
        $res = requete($cnx, $req, $param);
        if($res===false){
            return false;
        }
        return $res -> fetchAll();

    }

    function modifier(){
        
    }

    function suprimmer(){

    }
?>