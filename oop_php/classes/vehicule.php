<?php

require_once 'vehicule.php';
abstract class Vehicule{
    protected $marque;
    protected $modele;
    protected $annee;
    public function __construct(string $marque ,string $modele,string $annee) {
        $this->marque = $marque;
        $this->modele = $modele;
        $this->annee = $annee;
    }
    public function __tostring() {
        return "Marque : {$this->marque} \n Modele : {$this->modele} \n Annee : {$this->annee}";
    }
    public function getModel(){
        return $this->modele;
    }
    public function setModel(string $modele){
        $this->modele = $modele;
    }
    public function getMarque(){
        return $this->marque;
    }
    public function setMarque(string $marque){
        $this->marque = $marque;
    }
    public function getAnnee(){
        return $this->annee;
    }
    
    public function setAnnee(string $annee){
        $this->annee = $annee;
    }
    public function afficherInfos(){
        echo "La marque de cette Vehicule : {$this->marque}\n || De Modele : {$this->modele} ||\n En annee : {$this->annee} ";
    }
        
}