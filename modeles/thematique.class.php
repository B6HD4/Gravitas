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
         * @param string|null $idThematique
         * @param string|null $libelle
         */
        public function __construct(?string $idThematique, ?string $libelle) {
                $this->idThematique = $idThematique;
                $this->libelle = $libelle;
        }

        /**
         * @return string|null
         */
        public function getIdThematique(): ?string {
                return $this->idThematique;
        }

        /**
         * @param string|null $idThematique
         */
        public function setIdThematique(?string $idThematique): void {
                $this->idThematique = $idThematique;
        }

        /**
         * @return string|null
         */
        public function getLibelle(): ?string {
                return $this->libelle;
        }

        /**
         * @param string|null $libelle
         */
        public function setLibelle(?string $libelle): void {
                $this->libelle = $libelle;
        }


}
