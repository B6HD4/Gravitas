<?php

class UtilisateurDao{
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

    public function find(?string $id): ?Utilisateur
    {
        $sql="SELECT * FROM UTILISATEUR WHERE idUser= :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array("id"=>$id));
        $pdoStatement->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'Utilisateur');
        $Utilisateur = $pdoStatement->fetch();
        return $Utilisateur;
    }

    public function findAll(){
        $sql="SELECT * FROM UTILISATEUR";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $pdoStatement->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'Utilisateur');
        $Utilisateurs = $pdoStatement->fetchAll();
        return $Utilisateurs;
    }

    public function findAssoc(?string $id): ?array
    {
        $sql="SELECT * FROM UTILISATEUR WHERE idUser= :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array("id"=>$id));
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $Utilisateur = $pdoStatement->fetch();
        return $Utilisateur;
    }

    public function findAllAssoc(){
        $sql="SELECT * FROM UTILISATEUR";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $Utilisateurs = $pdoStatement->fetchAll();
        return $Utilisateurs;
    }

    public function hydrate($tableauAssoc): ?Utilisateur
    {
        $Utilisateur = new Utilisateur();
        $Utilisateur->setId($tableauAssoc['id']);
        $Utilisateur->setNom($tableauAssoc['nom']);
        $Utilisateur->setImage($tableauAssoc['image']);
        return $Utilisateur;
    }

    public function hydrateAll($tableau): ?array{
        $Utilisateurs = [];
        foreach($tableau as $tableauAssoc){
            $Utilisateur = $this->hydrate($tableauAssoc);
            $Utilisateurs[] = $Utilisateur;
        }
        return $Utilisateurs;
    }
}