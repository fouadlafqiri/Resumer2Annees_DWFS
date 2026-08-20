<?php 

namespace Src\Models;

use App\Models\Model;

class UserModel extends Model{
    protected $id;
    protected $email;
    protected $password;
    public function __construct(){
        $this->table = 'Users';
    }   
    public function getId()  {
        return $this->id;
    }
    public function setId(int $id)  {
        return $this->id = $id;
    }
    public function getEmail()  {
        return $this->email;
    }  
    public function setEmail($email)  {
        $this->email = $email;
    }
    public function getPassword()  {
        return $this->password;
    }
    public function setPassword($password)  {
        $this->email = $password;
    }
    public function findByEmail($email){
        return $this->requete("SELECT * FROM {$this->table} WHERE email = ?", [$email] )->fetch();
    }
}



?>