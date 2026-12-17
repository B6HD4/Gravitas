<?php

class BadgeDao{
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


    public function find(?string $id): ?Badge
    {
        $sql="SELECT * FROM BADGE WHERE idBadge= :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array("id"=>$id));
        $pdoStatement->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'Badge');
        $Badge = $pdoStatement->fetch();
        return $Badge;
    }

    public function findAll(){
        $sql="SELECT * FROM BADGE";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $pdoStatement->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'Badge');
        $Badges = $pdoStatement->fetchAll();
        return $Badges;
    }

    public function findAssoc(?string $id): ?array
    {
        $sql="SELECT * FROM BADGE WHERE idBadge= :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array("id"=>$id));
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $Badge = $pdoStatement->fetch();
        return $Badge;
    }

    public function findAllAssoc(){
        $sql="SELECT * FROM BADGE";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $Badge = $pdoStatement->fetchAll();
        return $Badge;
    }

    public function hydrate($tableauAssoc): ?Badge
    {
        $Badge = new Badge();
        $Badge->setId($tableauAssoc['id']);
        $Badge->setNom($tableauAssoc['nom']);
        $Badge->setImage($tableauAssoc['image']);
        return $Badge;
    }

    public function hydrateAll($tableau): ?array{
        $Badges = [];
        foreach($tableau as $tableauAssoc){
            $Badge = $this->hydrate($tableauAssoc);
            $Badges[] = $Badge;
        }
        return $Badges;
    }
}