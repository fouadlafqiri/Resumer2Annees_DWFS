<?php


namespace App\Models;




class UsersModel extends Model{
    protected $id ;
    protected $email ;
    protected $password ;
    public function __construct(){                          
        $this->table = 'users' ;
    }

    // getId
    public function getId(){
        return $this->id ;
    }
    // setId
    public function setId(int $id){
        $this->id = $id ;
    }
    // getEmail
    public function getEmail(){
        return $this->email ;
    }
    // setEmail
    public function setEmail(string $email){
        $this->email = $email ;
    }
    // getPassword
    public function getPassword(){
        return $this->password ;
    }
    // setPassword
    public function setPassword(string $password){
        $this->password = $password ;
    }

}