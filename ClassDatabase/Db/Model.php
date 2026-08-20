<?php
namespace App\Db;

use DB;
class Model{
    protected $table ;
    protected $db;
    public function __construct(){
        $this->db = DB::getIntance();

    }
    public function requete(string $sql,? array $attributs=null){

        $this->db = DB::getInstance();
        if($attributs != null){
            $query = $this->db->prepare($sql);
            $query->execute($attributs);
            return $query;
        }
        $query = $this->db->query($sql);
        return $query;
    }
    public function findAll(){
        $query = $this->requete('SELECT * FROM '.$this->table);
        return $query->fetchAll();
    }
    public function findBy(array $values){
        $key = [];
        $value = [];
        foreach($values as $keys => $valeurs){
            $key[] = "$keys = ?";
            $value[] = $valeurs;
        }
        $listes = implode(' AND',$key);
        return $this->requete("SELECT * FROM {$this->table} WHERE $listes" )->fetchAll();
        
    }
    public function find(int $id){
        return $this->requete("SELECT * FROM {$this->table} WHERE id =  $id")->fetch();
    }
    public function create(Model $model)  {
        $champs = [];
        $values = [];
        $inter = [];
        foreach($model as $champ => $valuer){
            if($values != null && $champ != 'db' && $champ != 'table'){
                $champs[] = $champ;
                $inter[] = "?";
                $values[] = $valuer;
            }
            $listes = implode(', ',$champs);
            $listes =  implode(', ',$inter);

    }
    return $this->requete('INSERT INTO ' . $this->table . ' ('  . $listes . ' )' . "VALUES ( " . $listes . " )" , $values );
}
    public function update(int $id, Model $model) {
        $champs = [];
        $values = [];
        foreach($model as $keys=>$valeur){
            if($valeur != null && $keys != 'db' && $keys != 'table'){
                $champs[] = "$keys = ?";
                $values[] = $valeur;
            }

        }
        $values = $id;
        $listes = implode(", ",$keys);
        return $this->requete("UPDATE {$this->table} WHERE id = ?" , [$id]);

    }
    public function Delete(int $id){
        return $this->requete("DELETE FROM {$this->table} . WHERE id = ? " , [$id]);
    }
    public function hydrate(array $donnees){
        foreach($donnees as $key => $values  ){
            $method = "SET " . ucfirst($key);
            if(method_exists($this , $method)){
                $method($values);
            }
        }
        return $this;
    }
}

?>