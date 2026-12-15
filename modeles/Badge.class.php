<?php

/**
 *
 */
class Badge {
        /**
         * @var string|null
         */
        private string|null $id = null;
        /**
         * @var string|null
         */
        private string|null $libelle = null;
        /**
         * @var string|null
         */
        private string|null $lienImage = null;

        /**
         * @param string|null $id
         * @param string|null $libelle
         * @param string|null $lienImage
         */
        public function __construct(?string $id, ?string $libelle, ?string $lienImage)
        {
                $this->id = $id;
                $this->libelle = $libelle;
                $this->lienImage = $lienImage;
        }

        /**
         * @return string|null
         */
        public function getId(): ?string
        {
                return $this->id;
        }

        /**
         * @param string|null $id
         */
        public function setId(?string $id): void
        {
                $this->id = $id;
        }

        /**
         * @return string|null
         */
        public function getLibelle(): ?string
        {
                return $this->libelle;
        }

        /**
         * @param string|null $libelle
         */
        public function setLibelle(?string $libelle): void
        {
                $this->libelle = $libelle;
        }

        /**
         * @return string|null
         */
        public function getLienImage(): ?string
        {
                return $this->lienImage;
        }

        /**
         * @param string|null $lienImage
         */
        public function setLienImage(?string $lienImage): void
        {
                $this->lienImage = $lienImage;
        }


}