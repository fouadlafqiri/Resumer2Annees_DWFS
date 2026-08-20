<?php

namespace Project\Src\Models;

use core\Database;
class Category{
    private $db;
    private $table;
    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->table = "category";
    }
    public function requete($sql,?array $attrs=null) {
        if($attrs!=null){
            $query = $this->db->prepare($sql);
            $query->execute();
            return $query;
        }
        return $this->db->query($sql);
    }
    public function addCategory($name,$user_id){
        return $this->requete("INSERT INTO {$this->table} (name,user_id) VALUES (?,?)",[$name,$user_id]);
    }
    public function findAll($user_id){
        return $this->requete("SELECT * FROM {$this->table} WHERE user_id = ?",[$user_id])->fetchAll();
    }
    public function removeCategory($id){
        return $this->requete("DELETE FROM {$this->table} WHERE id = ?",[$id]);
    }
    
}