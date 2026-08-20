<?php
try{
    $con= new PDO('mysql:host = localhost; dbname=crud_pdo','root','');

}catch(PDOException $e){
    
    echo 'error:'.$e -> getMessage();
}
?>