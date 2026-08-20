<?php
require_once '../interfaces/Utilisateur.php';
class Admin implements Utilisateur{
    protected $nom;
    protected $region;
    protected $prix_abo;
    protected $pass;
    public function __construct(string $nom,string $region, float $prix_abo,string $pass) {
        $this->nom = $nom;
        $this->region = $region;
        $this->prix_abo = $prix_abo;
        $this->pass = $pass;
    }
    public function getNom() {
        return $this->nom;
    }
    public function getPrixAbo() {
        return $this->prix_abo;
    }
    public function setPrixAbo(){
        if($this->region === "Sud"){
            return $this->prix_abo = Utilisateur::ABONNEMENT / 5 ;

        }else{
            return $this->prix_abo = Utilisateur::ABONNEMENT / 3;
        }
    }
}

?>