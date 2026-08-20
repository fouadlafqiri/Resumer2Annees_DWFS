<?php
require_once "../interfaces/Animal.php";
abstract class Creature implements Animal{
    protected $nom;
    protected $age;
    protected $poids;

    public function __construct(string $nom , string $age, string $poids){
        $this->nom = $nom;
        $this->age = $age;
        $this->poids = $poids;
    }
    public function getNom(){
        return $this->nom;
    }
    public function description(){
        return "Nom: " . $this->nom. " , Age: " .$this->age." , Poids: " .$this->poids;
    }
    abstract function crier();
    public function __tostring(){
        return $this->description() . "<br>" .  " Deplacement :  " . $this->seDeplacer() . "<br>".  $this->crier()  ;
    }
}