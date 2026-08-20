<?php 

class Complex{
    private $nombreReel;
    private $nombreImag;
    public function __construct(float $nombreReel = 0,float $nombreImag=0) {
        $this->nombreReel = $nombreReel;
        $this->nombreImag = $nombreImag;
    }
    public function __tostring(){
        return $this->nombreImag . ' + ' . ' * ' . ' i';
    }
    public function getNombreReel(){
        return $this->nombreReel;
    }
    public function getNombreImag(){
        return $this->nombreImag;
    }
    public function setNombreReel($nombreReel){
        $this->nombreReel = $nombreReel;
    }
    public function setNombreImag($nombreImag){
        $this->nombreImag= $nombreImag;
    }
    public function ajouter(complex $z1){
        $z = new Complex();
        $z->nombreReel = $this->nombreReel + $z1->nombreReel;
        $z->nombreImag= $this->nombreImag + $z1->nombreImag;
        return $z;
    }
    public function soustraction(complex $z1){
        $z = new Complex();
        $z->nombreReel = $this->nombreReel - $z1->nombreReel;
        $z->nombreImag= $this->nombreImag - $z1->nombreImag;
        return $z;

    }
    public function produit(complex $z1){
        $z = new Complex();
        $z->nombreReel = ($this->nombreReel * $z1->nombreReel) + ($this->nombreImag - $z1->nombreImag);
        
    }
    public function deviser(complex $z1){
        $z = new Complex();
        $z->nombreReel = $this->nombreReel  /$z1->nombreReel;
        $z->nombreImag= $this->nombreImag / $z1->nombreImag;
        return $z;

    }
}

?>