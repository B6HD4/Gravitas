<?php

/**
 *
 */
class Article {

    /** 
    * @var string|null 
    */
    private string|null $idArticle;

    /** 
    * @var string|null 
    */
    private string|null $titre;

    /** 
    * @var string|null 
    */
    private string|null $contenu;

    /** 
    * @var string|null 
    */
    private string|null $idThematique;

    /**
     * @param string|null $id
     * @param string|null $titre
     * @param string|null $contenu
     * @param string|null $thematique_id
     */
    public function __construct(?string $id = null, ?string $titre = null, ?string $contenu = null, ?string $thematique_id = null)
    {
        $this->idArticle = $id;
        $this->titre = $titre;
        $this->contenu = $contenu;
        $this->idThematique = $thematique_id;
    }

    /**
     * @return string|null
     */
    public function get_id(): ?string
    {
        return $this->id;
    }

    /**
     * @param string|null $id
     * @return void
     */
    public function set_id(?string $id): void
    {
        $this->id = $id;
    }

    /**
     * @return string|null
     */
    public function get_titre(): ?string
    {
        return $this->titre;
    }

    /**
     * @param string|null $titre
     * @return void
     */
    public function set_titre(?string $titre): void
    {
        $this->titre = $titre;
    }

    /**
     * @return string|null
     */
    public function get_contenu(): ?string
    {
        return $this->contenu;
    }

    /**
     * @param string|null $contenu
     * @return void
     */
    public function set_contenu(?string $contenu): void
    {
        $this->contenu = $contenu;
    }

    /**
     * @return string|null
     */
    public function get_thematique_id(): ?string
    {
        return $this->thematique_id;
    }

    /**
     * @param string|null $thematique_id
     * @return void
     */
    public function set_thematique_id(?string $thematique_id): void
    {
        $this->thematique_id = $thematique_id;
    }
}