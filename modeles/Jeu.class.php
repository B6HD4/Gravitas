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
        private string|null $id = null;
        /**
         * @var string|null
         */
        private string|null $nom = null;
        /**
         * @var string|null
         */
        private string|null $description = null;
        /**
         * @var string|null
         */
        private string|null $lien = null;
        /**
         * @var string|null
         */
        private string|null $type = null;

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

        /**
         * @return string|null
         */
        public function getType(): ?string
        {
                return $this->type;
        }

        /**
         * @param string|null $type
         */
        public function setType(?string $type): void
        {
                $this->type = $type;
        }
}