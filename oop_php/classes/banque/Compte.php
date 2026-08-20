<?php

namespace App\banque;
use App\client\Compte as ClientCompte; 
class Compte{
    protected $sold;
    protected $titulaire;
    public function __construct(float $sold, ClientCompte $titulaire) {
        $this->sold = $sold;
        $this->titulaire = $titulaire;
    }
    public function __toString() {
        return "Monsieur : " . $this->titulaire;
    }
    public function getTitulaire(){
        return $this->titulaire;
    }
    public function setTitulaire(ClientCompte $titulaire) {
        $this->titulaire = $titulaire;
    }
    public function getSold(){
        return $this->sold;
    }
    public function setSold(float $sold) {
        $this->sold = $sold;

    }
    
    public function retirer(float $montant){
        if($this->sold >= $montant){
            $this->sold -= $montant;
        }else{
            echo "Sold insuffisant";
        }
    }
    public function desposer($montant){
        return $this->sold += $montant;
    }
}
