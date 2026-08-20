<?php


class Voiture extends Vehicule{
    protected $marque;
    protected $modele;
    protected $annee;
    protected $nombresPorte;
    public function __construct(string $marque,string  $modele ,string $annee, int $nomvbrePorte) {
        $this->marque = $marque;
        $this->modele = $modele;
        $this->annee = $annee;
        $this->nombresPorte = $nomvbrePorte;
    }
    


}