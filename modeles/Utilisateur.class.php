<?php

/**
 *
 */
class Utilisateur {
        /**
         * @var string|null
         */
        private string|null $id = null;
        /**
         * @var string|null
         */
        private string|null $pseudo = null;
        /**
         * @var string|null
         */
        private string|null $email = null;
        /**
         * @var string|null
         */
        private string|null $password = null;
        /**
         * @var string|null
         */
        private string|null $droits = null;

        /**
         * @param string|null $id
         * @param string|null $pseudo
         * @param string|null $email
         * @param string|null $password
         * @param string|null $droits
         */
        public function __construct(?string $id, ?string $pseudo, ?string $email, ?string $password, ?string $droits)
        {
                $this->id = $id;
                $this->pseudo = $pseudo;
                $this->email = $email;
                $this->password = $password;
                $this->droits = $droits;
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