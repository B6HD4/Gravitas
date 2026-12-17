<?php

class ThematiqueDao{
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


    public function find(?string $id): ?Thematique
    {
        $sql="SELECT * FROM THEMATIQUE WHERE idThematique = :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array("id"=>$id));
        $pdoStatement->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'THEMATIQUE');
        $thematique = $pdoStatement->fetch();
        return $thematique;
    }

    public function findAll(){
        $sql="SELECT * FROM THEMATIQUE";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $pdoStatement->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'THEMATIQUE');
        $thematique = $pdoStatement->fetchAll();
        return $thematique;
    }

    public function findAssoc(?string $id): ?array
    {
        $sql="SELECT * FROM THEMATIQUE WHERE idThematique= :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array("id"=>$id));
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $thematique = $pdoStatement->fetch();
        return $thematique;
    }

    public function findAllAssoc(){
        $sql="SELECT * FROM THEMATIQUE";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $thematique = $pdoStatement->fetchAll();
        return $thematique;
    }

    public function hydrate($tableauAssoc): ?Thematique
    {
        $thematique = new Thematique();
        $thematique->set_id($tableauAssoc['idThematique']);
        $thematique->set_libelle($tableauAssoc['Libelle']);
        return $thematique;
    }

    public function hydrateAll($tableau): ?array{
        $thematiques = [];
        foreach($tableau as $tableauAssoc){
            $thematique = $this->hydrate($tableauAssoc);
            $thematiques[] = $thematique;
        }
        return $thematiques;
    }
}