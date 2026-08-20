<?php


namespace core;
use core\Database;
class User{
    private $db;
    private $table;
    public function  __construct(){
        $this->db = (new Database())->getConnection();
        $this->table = 'user';
    }
    public function requete($sql,?array $attrs= null){
        if($attrs!=null){
            $query = $this->db->prepare($sql);
            $query->execute();
            return $query ;
        }
        $query = $this->db->query($sql);
        return $query;
    }
    public function findAll(){
        $sql = "SELECT * FROM {$this->table}";
        $query = $this->requete($sql);
    }
    public function findByName($name){
        return $this->requete("SELECT * FROM {$this->table} WHERE name = ?",[$name])->fetch();
    }
    public function register($name,$password){
        return $this->requete("INSERT INTO {$this->table} (name,password) VALUES (?,?)",[$name,$password]);
    }

}