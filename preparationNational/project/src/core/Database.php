<?php


namespace core;
use PDO;
use PDOException;
class Database{
    private $con ;
    public function __construct(){
        $config = require __DIR__.'/../config/config.php';
        try{
            $this->con = new PDO($config['localhost'], $config['username'], $config['password']);
                $this->con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $this->con->exec("CREATE DATABASE IF NOT EXISTS " . $config['database']);
                $this->con->exec("USE " . $config['database']);
        } catch (PDOException $e) {
            die('Connection failed: ' . $e->getMessage());
        }
    }
    public function getConnection(){
        return $this->con;
    }  
}