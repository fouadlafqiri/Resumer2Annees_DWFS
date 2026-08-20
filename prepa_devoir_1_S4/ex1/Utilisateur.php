<?php 


namespace ex1;

abstract class Utilisateur{
    protected $id;
    protected $nom;
    protected $prenom;
    protected $tel;
    public function __construct($id,$nom,$prenom,$tel){
        $this->id =     $id;
        $this->nom =    $nom;
        $this->prenom = $prenom;
        $this->tel =    $tel;
    }
    abstract public function afficherProfile();
    
}


