<?php
namespace App\Src\Models;
use App\src\Core\Database;
use function PHPUnit\Framework\returnArgument;

class Model{
    protected $table;
    private $db;
    public function __construct(){
        $this->db = (new Database())-> getConnexion();

    }
    public function requete(string $sql,?array $atributs=null) {
        if($atributs !== null){
            $query = $this->db->prepare($sql);
            $query->execute($atributs);
            return $query;  
        }
        return $this->db->query($sql)->fetchAll();
    }
    public function findAll(){
        return $this->requete("SELECT * FROM {$this->table}")->fetchAll();
    }
    public function findById(int $id)  {
        return $this->requete("SELECT * FROM {$this->table} WHERE id=?",[$id])->fetch();
    }
    public function create(array $data){
        $keys = array_keys($data);
        $espaces  =implode(' , ' ,array_fill(0,count($data),'?'));
        $values = array_values($data);

        $listeKeys = implode(' , ',$keys);
        

        return $this->requete("INSERT INTO {$this->table} ($listeKeys) VALUES ($espaces)" ,$values);
    }
    public function delete($id){
        return $this->requete("DELETE FROM {$this->table} WHERE id=?",[$id]);
    } 
}




// ["key" => "value"]
// ["id" => 1,
// "nom " => "fouad"]
// 