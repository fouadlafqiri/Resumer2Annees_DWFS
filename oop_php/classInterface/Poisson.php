<?php

require_once "../interfaces/Animal.php";
require_once "Creature.php";

class Poisson extends Creature{
    public function seDeplacer(){
        return "Le poisson se deplace en nageant a une vitesse de ".(Animal::VITESSE_MIN * 3)." km/h";
    }
    public function crier(){
        return "Ne crier pas ! ";
    }
}