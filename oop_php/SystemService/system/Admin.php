<?php
namespace App\system;
use App\system;
class Admin extends Utilisateur {
    private $niveauAcces;

    public function __construct(string $nom, string $email, string $niveauAcces) {
        parent::__construct($nom, $email);
        $this->niveauAcces = $niveauAcces;
    }

    public function getNiveauAcces() {
        return $this->niveauAcces;
    }

    public function setNiveauAcces(string $niveauAcces) {
        $this->niveauAcces = $niveauAcces;
    }

    public function getRole() {
        return "Admin";
    }
}
?>