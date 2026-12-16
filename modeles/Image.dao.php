<?php

class ImageDao{
    private ?PDO $pdo;

    public function __construct(?PDO $pdo=null){
        $this->pdo = $pdo;
    }

    

    /**
     * Get the value of pdo
     */ 
    public function getPdo(): ?PDO
    {
        return $this->pdo;
    }

    /**
     * Set the value of pdo
     *
     */ 
    public function setPdo($pdo): void
    {
        $this->pdo = $pdo;
    }


    public function find(?string $id): ?Image
    {
        $sql="SELECT * FROM IMAGE WHERE lienImage = :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array("id"=>$id));
        $pdoStatement->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'IMAGE');
        $image = $pdoStatement->fetch();
        return $image;
    }

    public function findAll(){
        $sql="SELECT * FROM IMAGE";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $pdoStatement->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'IMAGE');
        $image = $pdoStatement->fetchAll();
        return $image;
    }

    public function findAssoc(?string $id): ?array
    {
        $sql="SELECT * FROM IMAGE WHERE lienImage= :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array("lienImage"=>$id));
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $image = $pdoStatement->fetch();
        return $image;
    }

    public function findAllAssoc(){
        $sql="SELECT * FROM IMAGE";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $image = $pdoStatement->fetchAll();
        return $image;
    }

    public function hydrate($tableauAssoc): ?Image
    {
        $image = new Image();
        $image->set_lien($tableauAssoc['lienImage']);
        $image->set_libelle($tableauAssoc['libelle']);
        return $image;
    }

    public function hydrateAll($tableau): ?array{
        $images = [];
        foreach($tableau as $tableauAssoc){
            $image = $this->hydrate($tableauAssoc);
            $images[] = $image;
        }
        return $images;
    }
}