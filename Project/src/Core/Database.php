<?php
namespace Project\Src\Core;
use PDO;
use PDOException;
class Database extends PDO{
    private static $instance;
    private const DBHOST = 'localhost';
    private const DBNAME = 'localhost';
    private const DBUSER = 'root';
    private const DBPASS = '';
    private const DBCHARSET = 'utf8u4mb';

    private function __construct(){
        $_dsn = "mysql:dbname =" . self::DBNAME . ' host:' . self::DBHOST;
        try{
            parent::__construct($_dsn , self::DBUSER,self::DBPASS);
            $this->setAttribute(PDO::MYSQL_ATTR_INIT_COMMAND,"SET NAMES utf8");
            $this->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
            $this->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        }
        catch(PDOException $error){
            die($error->getMessage());
        }
    }
    public function getInstance()  {
        if(self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance;
    }
}

?>