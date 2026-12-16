<?php

/**
 *
 */
class Thematique {
    /**
     * @var string|null
     */
    private string|null $idThematique;
    /**
     * @var string|null
     */
    private string|null $libelle;


    /**
     * @param string|null $id
     * @param string|null $libelle
     */
    public function __construct(?string $id = null, ?string $libelle = null)
    {
        $this->idThematique = $id;
        $this->libelle = $libelle;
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
