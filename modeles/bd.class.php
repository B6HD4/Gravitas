<?php

class Bd{
    private static ?Bd $instance = null;

    private ?PDO $pdo;

    private function __construct(){
        try {
            $this->pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8', DB_USER, DB_PWD);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        catch(PDOException $e){
    
            die('Connexion a la base de donnees echouee : ' . $e->getMessage());
        }
    }

    public static function getInstance(): Bd{
        if (self::$instance == null){
            self::$instance = new Bd();
        }
        return self::$instance;
    }

    public function getConnexion(): PDO{
        return $this->pdo;
    }

    //empecherd de cloner l'objet
    private function __clone(){

    }

    //empecher de deserialiser l'objet
    //deserialiser : transformer des donnees serialisees (comme un texte JSON, du XML ou un flux binaire) en une structure exploitable par un programme
    public function __wakeup(){
            throw new Exception("Un singleton ne doit pas etre deserialise");
    }

}