<?php
session_start();
require_once 'connexion.php';
if(isset($_POST['submit'])){
    if(!empty($_POST['name']) && !empty($_POST['prenom']) && !empty($_POST['email'])){
        $name = strip_tags($_POST['login']);
        $prenom = strip_tags($_POST['prenom']);
        $email = strip_tags($_POST['email']);
        $sql = "INSERT INTO auteurs(nomAuteur,prenomAuteur,emailAuteur) VALUES (:name,:prenom,:email)";
        $req = $con->prepare($sql);
        $req->bindValue(':name' ,$name,PDO::PARAM_STR);
        $req->bindValue(':prenom' ,$prenom,PDO::PARAM_STR);
        $req->bindValue(':email' ,$email,PDO::PARAM_STR);
        $req->execute();
        header("location:listeLivres.php");
    }else{  
        header("location:ajouterAuteur.html");
    }
}
?>