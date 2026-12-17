<?php

/**
 *
 */
class Image {

        /**
         * @var string|null
         */
        private string|null $lienImage;

        /**
         * @var string|null
         */
        private string|null $libelle;

        /**
         * @param string|null $lienImage
         * @param string|null $libelle
         */
        public function __construct(?string $lienImage, ?string $libelle) {
                $this->lienImage = $lienImage;
                $this->libelle = $libelle;
        }

        /**
         * @return string|null
         */
        public function getLienImage(): ?string {
                return $this->lienImage;
        }

        /**
         * @param string|null $lienImage
         */
        public function setLienImage(?string $lienImage): void {
                $this->lienImage = $lienImage;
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