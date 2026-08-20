<?php
class Employe{
    private $nom;
    private $age;
    private $post;
    private $salaireMonsuel;
    private $active;
    public function  __construct(string $nom,int $age , string $post,float $salaireMonsuel=0,bool $active=true){
        $this->nom=$nom;
        $this->age=$age;
        $this->post=$post;
        $this->salaireMonsuel=$salaireMonsuel;
        $this->active=$active;
    }
    public function __tostring() {
        $etat = $this->estActive();
        return 'le nom est : ' . $this->nom . "\n| l'age est :  " . $this->age. "\n| Le salaire est" . $this->salaireMonsuel ."\n| l'etat de l'employer est : " . $etat . " |";
    }
    public function estActive()  {
        if($this->active == true)
            return 'Active';
        else{
            return "N'a pas active";
        }
    }
    public function getNom() {
        return $this->nom;
    }
    public function setName(string $nom){
        $this->nom = $nom;
    }
    public function getAge() {
        return $this->age;
    }
    public function setAge(int $age){
        $this->age = $age;
    }
    public function getPost() {
        return $this->post;
    }
    public function setPost(string $post){
        $this->nom = $post;
    }
    public function getSalaireMonsuel() {
        return $this->salaireMonsuel;
    }
    public function setSalaireMonsuel(float $salaireMonsuel) {
        return $this->salaireMonsuel;
    } 
    public function getActive() {
        $etat = $this->estActive(); 
        return $this->active;
        
    }
   public function calculeSalaire(){
        return $this->salaireMonsuel * 12;
    }
    public function updateSalaire(float $salaireMonsuel) {
        return $this->salaireMonsuel = $salaireMonsuel;
    }
    public function ajouteSalaire(float $salaire)  {
        return $this->salaireMonsuel += $salaire;
    }
    public function afficherInfos(){
        $etat = $this->estActive();
        echo "Le nom est :{$this->nom}<br>";
        echo "L'age de {$this->nom } est :{$this->age}<br>";
        echo "Le post de {$this->nom}  :{$this->post}<br>";
        echo "Ce empolyeur {$this->nom} est :" . $etat;
        echo "<hr>";
    }

}