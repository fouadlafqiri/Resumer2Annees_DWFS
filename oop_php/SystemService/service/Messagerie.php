<?php

namespace App\service;
use App\system\Utilisateur;
class Messagerie {
    private $utilisateur;

    public function __construct(Utilisateur $utilisateur) {
        $this->utilisateur = $utilisateur;
    }
    public function envoyerMessage($message) {
        return "Le nom est : {$this->utilisateur->getNom()} l'email est : " . $this->utilisateur->getEmail() . "le message envoyer est : {$message}\n";
    }
}