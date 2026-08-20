<?php
try{
    $con = new PDO('mysql:host=localhost;dbname=banque', 'root', '');
}
catch(Exception $e){
    die('Erreur : '.$e->getMessage());
}



?>