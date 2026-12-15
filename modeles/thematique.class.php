<?php

class Thematique {
    private string|null $id;
    private string|null $libelle;


    public function __construct(?string $id = null, ?string $libelle = null)
    {
        $this->id = $id;
        $this->libelle = $libelle;
    }


    public function get_id(): ?string
    {
        return $this->id;
    }

    public function set_id(?string $id): void
    {
        $this->id = $id;
    }

    public function get_libelle(): ?string
    {
        return $this->libelle;
    }

    public function set_libelle(?string $libelle): void
    {
        $this->libelle = $libelle;
    }
}
