<?php

/**
 *
 */
class Badge {
        /**
         * @var string|null
         */
<<<<<<< HEAD
        private string|null $idBadge;
=======
        private string|null $idBadge = null;
>>>>>>> f63f0a8 (ajout du dao badge)
        /**
         * @var string|null
         */
        private string|null $libelle;
        /**
         * @var string|null
         */
        private string|null $lienImage;
        /**
         * @var string|null
         */
        private string|null $idThematique;

        /**
         * @param string|null $idBadge
         * @param string|null $libelle
         * @param string|null $lienImage
         * @param string|null $idThematique
         */
        public function __construct(?string $idBadge, ?string $libelle, ?string $lienImage, ?string $idThematique)
        {
                $this->idBadge = $idBadge;
                $this->libelle = $libelle;
                $this->lienImage = $lienImage;
                $this->idThematique = $idThematique;
        }

        /**
         * @return string|null
         */
        public function getIdThematique(): ?string
        {
                return $this->idThematique;
        }

        /**
         * @param string|null $idThematique
         */
        public function setIdThematique(?string $idThematique): void
        {
                $this->idThematique = $idThematique;
        }
        /**
         * @return string|null
         */
        public function getIdBadge(): ?string
        {
                return $this->idBadge;
        }

        /**
         * @param string|null $idBadge
         */
        public function setIdBadge(?string $idBadge): void
        {
                $this->idBadge = $idBadge;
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