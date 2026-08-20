<?php
require_once('../class/Compte.php');
/**
 * compte courant
 */
class CompteCourant extends Compte{
    private $decouvert;
    public function __construct(float $sold,string $titulaire,float $decouvert=0){
        parent ::__construct( $sold ,  $titulaire);
        $this->decouvert = $decouvert;
    }
    public function getDecouvert()  {
        return $this->decouvert;
    }
    public function retirer(float $montant)  {
        if($montant > -$this->decouvert && $this->sold >= $montant+$this->decouvert){
            $this->sold-=$montant;
        }else{
            echo "Montant invalid ou sold insuffusant";
        }
    }
    public function __toString(){
        return "Titulaire : {$this->titulaire }\n || Sold : {$this->sold}\n || Decouvert : {$this->decouvert}\n" ;
    }
}