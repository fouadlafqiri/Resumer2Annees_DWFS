<?php 
try{
    $con = new PDO("mysql:host=localhost;dbname=cinema","root","");
}catch(PDOException $e){
    echo "Erreur de connexion a la base de donnee: ".$e->getMessage();
}


?>