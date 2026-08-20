<?php 

namespace ex1;
use ex1\Utilisateur;

class Patient extends Utilisateur{
    private $couvertureSociale;
    private $situationFamiliale;
    private $nbrEnfant;
    public function __construct($idd ,$name ,$firstName,$telephone,$CS,$SF,$NB){
        parent::__construct($idd,$name,$firstName,$telephone);
        $this->couvertureSociale = $CS;
        $this->situationFamiliale = $SF;
        $this->nbrEnfant = $NB;
    }

    public function afficherProfile(){
        echo "Le nom est : ".$this->nom . " le prenom est " . $this->nom;
           
    }

}

?>