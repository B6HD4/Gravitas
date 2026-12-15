<?php

/**
 *
 */
class Utilisateur {
        /**
         * @var string|null
         */
        private string|null $idUser;
        /**
         * @var string|null
         */
        private string|null $pseudo;
        /**
         * @var string|null
         */
        private string|null $email;
        /**
         * @var string|null
         */
        private string|null $password;
        /**
         * @var string|null
         */
        private string|null $droits;

        /**
         * @param string|null $idUser
         * @param string|null $pseudo
         * @param string|null $email
         * @param string|null $password
         * @param string|null $droits
         */
        public function __construct(?string $idUser, ?string $pseudo, ?string $email, ?string $password, ?string $droits)
        {
                $this->idUser = $idUser;
                $this->pseudo = $pseudo;
                $this->email = $email;
                $this->password = $password;
                $this->droits = $droits;
        }

        /**
         * @return string|null
         */
        public function getIdUser(): ?string
        {
                return $this->idUser;
        }

        /**
         * @param string|null $idUser
         */
        public function setIdUser(?string $idUser): void
        {
                $this->idUser = $idUser;
        }

        /**
         * @return string|null
         */
        public function getPseudo(): ?string
        {
                return $this->pseudo;
        }

        /**
         * @param string|null $pseudo
         */
        public function setPseudo(?string $pseudo): void
        {
                $this->pseudo = $pseudo;
        }

        /**
         * @return string|null
         */
        public function getEmail(): ?string
        {
                return $this->email;
        }

        /**
         * @param string|null $email
         */
        public function setEmail(?string $email): void
        {
                $this->email = $email;
        }

        /**
         * @return string|null
         */
        public function getPassword(): ?string
        {
                return $this->password;
        }

        /**
         * @param string|null $password
         */
        public function setPassword(?string $password): void
        {
                $this->password = $password;
        }

        /**
         * @return string|null
         */
        public function getDroits(): ?string
        {
                return $this->droits;
        }

        /**
         * @param string|null $droits
         */
        public function setDroits(?string $droits): void
        {
                $this->droits = $droits;
        }
}