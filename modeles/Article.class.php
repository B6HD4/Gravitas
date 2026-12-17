<?php

/**
 *
 */
class Article {

        /**
         * @var string|null
         */
        private string|null $idArticle;

        /**
         * @var string|null
         */
        private string|null $titre;

        /**
         * @var string|null
         */
        private string|null $contenu;

        /**
         * @var string|null
         */
        private string|null $idThematique;

        /**
         * @param string|null $idArticle
         * @param string|null $titre
         * @param string|null $contenu
         * @param string|null $idThematique
         */
        public function __construct(?string $idArticle = null,
                                    ?string $titre = null,
                                    ?string $contenu = null,
                                    ?string $idThematique = null) {
                $this->idArticle = $idArticle;
                $this->titre = $titre;
                $this->contenu = $contenu;
                $this->idThematique = $idThematique;
        }

        /**
         * @return string|null
         */
        public function getIdArticle(): ?string {
                return $this->idArticle;
        }

        /**
         * @param string|null $idArticle
         *
         * @return void
         */
        public function setIdArticle(?string $idArticle): void {
                $this->idArticle = $idArticle;
        }

        /**
         * @return string|null
         */
        public function getTitre(): ?string {
                return $this->titre;
        }

        /**
         * @param string|null $titre
         *
         * @return void
         */
        public function setTitre(?string $titre): void {
                $this->titre = $titre;
        }

        /**
         * @return string|null
         */
        public function getContenu(): ?string {
                return $this->contenu;
        }

        /**
         * @param string|null $contenu
         *
         * @return void
         */
        public function setContenu(?string $contenu): void {
                $this->contenu = $contenu;
        }

        /**
         * @return string|null
         */
        public function getIdThematique(): ?string {
                return $this->idThematique;
        }

        /**
         * @param string|null $idThematique
         *
         * @return void
         */
        public function setIdThematique(?string $idThematique): void {
                $this->idThematique = $idThematique;
        }
}