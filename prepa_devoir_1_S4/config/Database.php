<?php 
namespace config;

use Illuminate\Container\Attributes\DB;
use PDO;
class Database {
    private const HOST = "localhost";
    private const DBNAME = "CHU";
    private const USERNAME = "root";
    private const PASSWORD = "admin2018";
    private $instance;
    public static function getConnection(){
        try {
            $instance = new PDO("mysql:host=".self::HOST.";dbname=".self::DBNAME,self::USERNAME,self::PASSWORD);
            $instance->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
           
        } catch (\PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
        }
         return self::$instance;
    }
}
?>