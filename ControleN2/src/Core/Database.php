<?php 

namespace App\src\Core;
use PDO;
use PDOException;
class Database{
    private $connexion;
    public function __construct(){
        $config = include '../../config/config.php' ;
        try{
            $this->connexion = new PDO("mysql:host=".$config['host'].";dbname=".$config['dbname'],
             $config['user'], $config['password']);
            $this->connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->connexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        }catch(PDOException $e){
            die( $e->getMessage());
        }
    }
    public function getConnexion()  {
        return $this->connexion;
        
    }

}


?>



<!-- 
$con = new PDO("mysql:host=localhost;dbname='annonce' , 'root", '');
 -->