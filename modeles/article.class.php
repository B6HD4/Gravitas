<?php

class Article {
    private string|null $id;
    private string|null $titre;
    private string|null $contenu;
    private string|null $date_publication;
    private string|null $thematique_id;

    public function __construct(?string $id = null, ?string $titre = null, ?string $contenu = null, ?string $date_publication = null, ?string $thematique_id = null)
    {
        $this->id = $id;
        $this->titre = $titre;
        $this->contenu = $contenu;
        $this->date_publication = $date_publication;
        $this->thematique_id = $thematique_id;
    }

    public function get_id(): ?string
    {
        return $this->id;
    }

    public function set_id(?string $id): void
    {
        $this->id = $id;
    }

    public function get_titre(): ?string
    {
        return $this->titre;
    }

    public function set_titre(?string $titre): void
    {
        $this->titre = $titre;
    }

    public function get_contenu(): ?string
    {
        return $this->contenu;
    }

    public function set_contenu(?string $contenu): void
    {
        $this->contenu = $contenu;
    }

    public function get_date_publication(): ?string
    {
        return $this->date_publication;
    }

    public function set_date_publication(?string $date_publication): void
    {
        $this->date_publication = $date_publication;
    }

    public function get_thematique_id(): ?string
    {
        return $this->thematique_id;
    }

    public function set_thematique_id(?string $thematique_id): void
    {
        $this->thematique_id = $thematique_id;
    }
}