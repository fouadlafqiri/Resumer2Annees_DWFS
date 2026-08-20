<?php 
namespace ex1;
use ex1\Utilisateur;
class Medecin extends Utilisateur{
    private $dateAffectation;
    private $login;
    private $password; 
    public function __construct($id,$nom,$prenom,$tel,$dateAffectation,$login,$password){
        parent::__construct($id,$nom,$prenom,$tel);
        $this->dateAffectation = $dateAffectation;
        $this->login = $login;
        $this->password = $password;
    }
    public function afficherProfile() {
        echo "Profil du médecin : " . $this->nom . " et prenom est : " . $this->prenom;
    }
}
