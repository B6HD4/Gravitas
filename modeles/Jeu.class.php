<?php

namespace modeles;
/**
 *
 */
class Jeu
{
        /**
         * @var string|null
         */
        private string|null $idJeu;
        /**
         * @var string|null
         */
        private string|null $nom;
        /**
         * @var string|null
         */
        private string|null $description;
        /**
         * @var string|null
         */
        private string|null $lien;
        /**
         * @var string|null
         */
        private string|null $idThematique;

        /**
         * @param string|null $idJeu
         * @param string|null $nom
         * @param string|null $description
         * @param string|null $lien
         * @param string|null $idThematique
         */
        public function __construct(?string $idJeu, ?string $nom, ?string $description, ?string $lien, ?string $idThematique)
        {
                $this->idJeu = $idJeu;
                $this->nom = $nom;
                $this->description = $description;
                $this->lien = $lien;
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
        public function getIdJeu(): ?string
        {
                return $this->idJeu;
        }

        /**
         * @param string|null $idJeu
         */
        public function setIdJeu(?string $idJeu): void
        {
                $this->idJeu = $idJeu;
        }

        /**
         * @return string|null
         */
        public function getNom(): ?string
        {
                return $this->nom;
        }

        /**
         * @param string|null $nom
         */
        public function setNom(?string $nom): void
        {
                $this->nom = $nom;
        }

        /**
         * @return string|null
         */
        public function getDescription(): ?string
        {
                return $this->description;
        }

        /**
         * @param string|null $description
         */
        public function setDescription(?string $description): void
        {
                $this->description = $description;
        }

        /**
         * @return string|null
         */
        public function getLien(): ?string
        {
                return $this->lien;
        }

        /**
         * @param string|null $lien
         */
        public function setLien(?string $lien): void
        {
                $this->lien = $lien;
        }
}