<?php

class JeuDao{
    private ?PDO $pdo;

    public function __construct(?PDO $pdo=null){
        $this->pdo = $pdo;
    }

    public function getPdo(): ?PDO
    {
        return $this->pdo;
    }

    public function setPdo($pdo): void
    {
        $this->pdo = $pdo;
    }


    public function find(?string $id): ?Jeu
    {
        $sql="SELECT * FROM JEU WHERE idJeu= :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array("id"=>$id));
        $pdoStatement->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'Jeu');
        $Jeu = $pdoStatement->fetch();
        return $Jeu;
    }

    public function findAll(){
        $sql="SELECT * FROM JEU";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $pdoStatement->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'Jeu');
        $Jeux = $pdoStatement->fetchAll();
        return $Jeux;
    }

    public function findAssoc(?string $id): ?array
    {
        $sql="SELECT * FROM Jeu WHERE idJeu= :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array("id"=>$id));
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $Jeu = $pdoStatement->fetch();
        return $Jeu;
    }

    public function findAllAssoc(){
        $sql="SELECT * FROM JEU";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $Jeu = $pdoStatement->fetchAll();
        return $Jeu;
    }

    public function hydrate($tableauAssoc): ?Jeu
    {
        $Jeu = new Jeu();
        $Jeu->setId($tableauAssoc['id']);
        $Jeu->setNom($tableauAssoc['nom']);
        $Jeu->setImage($tableauAssoc['image']);
        return $Jeu;
    }

    public function hydrateAll($tableau): ?array{
        $Jeux = [];
        foreach($tableau as $tableauAssoc){
            $Jeu = $this->hydrate($tableauAssoc);
            $Jeux[] = $Jeu;
        }
        return $Jeux;
    }
}