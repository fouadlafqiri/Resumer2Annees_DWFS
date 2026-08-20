<?php

namespace App\system;
use App\system\Utilisateur;

class Client extends Utilisateur {
    private $adresse;

    public function __construct(string $nom, string $email, string $adresse) {
        parent::__construct($nom, $email);
        $this->adresse = $adresse;
    }

    public function getAdresse() {
        return $this->adresse;
    }

    public function setAdresse(string $adresse) {
        $this->adresse = $adresse;
    }

    public function getRole() {
        return "Client";
    }
}
?>