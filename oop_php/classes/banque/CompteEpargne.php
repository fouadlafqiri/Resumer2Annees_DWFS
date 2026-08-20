<?php
    require_once 'Compte.php';
class CompteEpargne extends Compte{
    private $tauxInterets ;
    public function __construct(float $sold,string $titulaire,float $tauxInterets)
    {
        parent ::__construct( $sold ,  $titulaire);
        $this->tauxInterets = $tauxInterets;
    }
    public function getTauxInterets()  {
        return $this->tauxInterets;
    }
    public function setTauxInterets(float $sold)  {
        return $this->tauxInterets = $sold;
    }

    public function CalculInterets(){
        $this->sold += $this->sold *($this->tauxInterets / 100);
    }
    public function __toString(){
        return parent::__toString()."Taux Interets {$this->tauxInterets}";
    }
}