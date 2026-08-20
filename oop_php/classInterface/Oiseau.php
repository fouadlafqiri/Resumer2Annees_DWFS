<?php
require_once "Creature.php";
class Oiseau extends Creature{
    public $envergure;
    public function __construct(string $nom, string $age, string $poids, float $envergure){    {
        
        parent::__construct($nom, $age, $poids);
        $this->envergure = $envergure;
    }
    }
    public function seDeplacer(){
        return "L'oiseau se deplace en volant ba une vitesse de ".(Animal::VITESSE_MIN * 5)." km/h";
    }
    public function crier(){
        return "Cui-cui ! ";
    }
    public function description(){
        return parent::description() . "<br>". "Avec un envergure de : " . $this->envergure;
    }
}

?>