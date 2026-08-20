<?php
$file = __DIR__."/info-connexion.txt";
if(!file_exists($file)){
    die('le fichier est introuvable');
}

$content = file_get_contents($file);
list($serveur,$user,$password,$db) = array_map('trim',explode('|',$content));


try{

    $conn = new PDO("mysql:host=$serveur;dbname=$db","$user","$password");
}catch(PDOException $e){
    echo "error: ". $e->getMessage();
}

?> 