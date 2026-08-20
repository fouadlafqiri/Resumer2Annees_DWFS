<?php 
 namespace App\client;
class Compte{
    private $nom;
    private $prenom;
    public function __construct(string $nom,string $prenom){
        $this->nom = $nom;
        $this->prenom = $prenom;
    }
    public function __toString() {
        return "Le nom est : ". $this->nom . " et le prenom est : " . $this->prenom;
    }
    public function getNom(){
        return $this->nom;
    }
    public function getPrenom(){
        return $this->prenom;
    }
    public function setNom(string $nom){
        $this->nom = $nom;
    }
    public function setPrenom(string $prenom){
        $this->prenom = $prenom;
    }
    
}
?>