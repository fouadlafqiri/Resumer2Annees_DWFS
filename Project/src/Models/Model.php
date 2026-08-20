<?php 

namespace Project\Src\Models;
use Project\Src\Core\Database;
class Model extends Database{
    protected $table;
    private $db;
    function  requete(string $sql,?array $attributs=null){
        $this->db = Database::getInstance();
        if($attributs != null){
            
            $query = $this->db->prepare($sql);
            $query->execute();
            return $query;
        }else{
            return $this->db->query($sql);
        }
    }
    function findAll()  {
        $query = $this->requete("SELECT * FROM {$this->table}");
        return $query->fetchAll();
    }       
    function findBy(array $attributs){
        $keys = [];
        $values = [];
        foreach($attributs as $key => $value){
            $keys[] = "$key = ?";
            $values []= $value;
        }
        $listeKeys = implode(' AND' , $keys);
        return $this->requete("SELECT * FROM {$this->table} WHERE {$listeKeys}" , $values)->fetchAll();
    }
    function find(int $id){
        $query = $this->requete("SELECT * FROM {$this->table} WHERE id = $id",);
        return $query->fetch();
    }
}
?>