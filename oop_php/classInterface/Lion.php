<?php
require_once "Creature.php";

class Lion extends Creature{
    
    public function seDeplacer(){
        return "Le lion se deplace en courant une 
        vitesse de : "
        .(Animal::VITESSE_MIN * 10)." km/h";
    }
    public function crier(){
        return "Rugissement ";
    }
}


?>