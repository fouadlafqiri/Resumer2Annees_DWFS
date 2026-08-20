<?php 

namespace Src\Models;

use App\Models\Model;

class ContactModel extends Model{
    private $id;
    private $nom;
    private $telephone;
    private $user_id;
    public function __construct(){
        $this->table = 'Contacts';
    }
    public function getId()  {
        return $this->id;
    }
    public function setId(int $id)  {
        return $this->id = $id;
    }
    public function getNom()  {
        return $this->nom;
    }  
    public function setEmail($nom)  {
        $this->nom = $nom;
    }
    public function getTelephone()  {
        return $this->telephone;
    }
    public function setTelephone($telephone)  {
        $this->telephone = $telephone;
    }
    public function getUserId(){
        return $this->user_id;
    }
    public function setUserId($user_id)  {
        $this->user_id = $user_id;
    }
    public function findByIduser($user_id){
        return $this->requete("SELECT * FROM {$this->table} WHERE user_id = ?", [$user_id] )->fetchAll();
    }
}



?>