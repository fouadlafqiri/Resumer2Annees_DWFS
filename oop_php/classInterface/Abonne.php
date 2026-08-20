<?php

require_once '../interfaces/Utilisateur.php';

class Abonne implements Utilisateur{
    protected $nom;
    protected $adresse;
    protected $prix_abo;
    protected $pass;
    public function __construct($nom, $adresse, $prix_abo) {
        $this->nom = $nom;
        $this->adresse = $adresse;
        $this->prix_abo = $prix_abo;
    }
    public function getNom() {
        return $this->nom;
    }
    public function getPrixAbo() {
        return $this->prix_abo;
    }
    public function setPrixAbo(){
        if($this->adresse === "Sud"){
            return $this->prix_abo = Utilisateur::ABONNEMENT / 2 ;

        }else{
            return $this->prix_abo = Utilisateur::ABONNEMENT;
        }
    }
}

?>