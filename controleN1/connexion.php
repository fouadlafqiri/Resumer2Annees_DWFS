<?php
try{
    $con = new PDO("mysql:host=localhost;dbname=cineplus",'root','');

}catch(PDOException $e){
    echo 'error' . $e->getMessage();
}
?>