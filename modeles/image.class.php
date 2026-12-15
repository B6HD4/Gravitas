<?php

class Image{
    private string|null $lien;
    private string|null $libelle;


    public function __construct(?string $lien = null, ?string $libelle = null)
    {
        $this->lien = $lien;
        $this->libelle = $libelle;
    }

    public function get_lien(): ?string
    {
        return $this->lien;
    }

    public function set_lien(?string $lien): void
    {
        $this->lien = $lien;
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