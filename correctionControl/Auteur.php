<?php
    class Auteur{
        private $nom ;
        private $prenom;
        private $email;
        public function __construct(string $nom ,string $prenom , string $email){
            $this->nom = $nom;
            $this->prenom = $prenom;
            $this->email = $email;
        }
        public function __tostring(){
            return 'Le nom est .' .$this->nom;
        }
        public function getNom()  {
            return $this->nom;
        }
        public function setNom(string $nom){
            $this->nom = $nom;
        }
        public function getPrenom()  {
            return $this->prenom;
        }
        public function setPrenom(string $prenom){
            $this->prenom = $prenom;
        }
        public function getEmail()  {
            return $this->prenom;
        }
        public function setEmail(string $prenom){
            $this->prenom = $prenom;
        }
        public function afficherAuteur(){
            return "Le Nom complete de l'auteur est {$this->nom} {$this->prenom} l'email de l'auteur est ; {$this->email}";
        }
    }
?>