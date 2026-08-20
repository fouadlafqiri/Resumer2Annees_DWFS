<?php 

namespace App\system;
abstract class Utilisateur {
    protected $nom;
    protected $email;

    public function __construct(string $nom,string $email) {
        $this->nom = $nom;
        $this->email = $email;
    }
    public function __tostring() {
        return "Utilisateur: " . $this->nom . ", Email: " . $this->email . "\n";
    }
    public function getNom() {
        return $this->nom;
    }

    public function getEmail() {
        return $this->email;
    }
    public function setEmail(string $email) {
        $this->email = $email;
    }
    abstract public function getRole();
}
?>