<?php

class ArticleDao{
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


    public function find(?string $id): ?Article
    {
        $sql="SELECT * FROM ARTICLE WHERE idArticle = :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array("id"=>$id));
        $pdoStatement->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'ARTICLE');
        $article = $pdoStatement->fetch();
        return $article;
    }

    public function findAll(){
        $sql="SELECT * FROM ARTICLE";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $pdoStatement->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'ARTICLE');
        $article = $pdoStatement->fetchAll();
        return $article;
    }

    public function findAssoc(?int $id): ?array
    {
        $sql="SELECT * FROM ARTICLE WHERE idArticle= :id";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array("id"=>$id));
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $article = $pdoStatement->fetch();
        return $article;
    }

    public function findAllAssoc(){
        $sql="SELECT * FROM ARTICLE";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute();
        $pdoStatement->setFetchMode(PDO::FETCH_ASSOC);
        $article = $pdoStatement->fetchAll();
        return $article;
    }

    public function hydrate($tableauAssoc): ?Article
    {
        $article = new Article();
        $article->set_id($tableauAssoc['id']);
        $article->set_titre($tableauAssoc['titre']);
        $article->set_contenu($tableauAssoc['contenu']);
        $article->set_thematique_id($tableauAssoc['idThematique']);
        return $article;
    }

    public function hydrateAll($tableau): ?array{
        $articles = [];
        foreach($tableau as $tableauAssoc){
            $article = $this->hydrate($tableauAssoc);
            $articles[] = $article;
        }
        return $articles;
    }
    public function findArticleDuJour(): ?Article
    {
        // Même article toute la journée, différent le lendemain
        $sql = "SELECT * FROM ARTICLE ORDER BY RAND(TO_DAYS(CURDATE())) LIMIT 1";
        $pdoStatement = $this->pdo->query($sql);
        $pdoStatement->setFetchMode(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'Article');
        $article = $pdoStatement->fetch();
        return $article ?: null;
    }
    //Faire la doc
}