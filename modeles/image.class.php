<?php

/**
 *
 */
class Image{

    /** 
    * @var string|null 
    */
    private string|null $lienImage;

    /** 
    * @var string|null 
    */
    private string|null $libelle;


    /**
     * @param string|null $lien
     * @param string|null $libelle
     */
    public function __construct(?string $lien = null, ?string $libelle = null)
    {
        $this->lienImage = $lien;
        $this->libelle = $libelle;
    }

    /**
     * @return string|null
     */
    public function get_lien(): ?string
    {
        return $this->lien;
    }

    /**
     * @param string|null $lien
     * @return void
     */
    public function set_lien(?string $lien): void
    {
        $this->lien = $lien;
    }

    /**
     * @return string|null
     */
    public function get_libelle(): ?string
    {
        return $this->libelle;
    }

    /**
     * @param string|null $libelle
     * @return void
     */
    public function set_libelle(?string $libelle): void
    {
        $this->libelle = $libelle;
    }
}