<?php 
require_once 'connexion.php';
session_start();
if(isset($_POST['btn'])){
    $login = strip_tags($_POST['login']);
    $password = strip_tags($_POST['password']);
    $sql = "SELECT * FROM utilisateurs WHERE login=:login AND pass=:password";
    $req = $con->prepare($sql);
    $req->bindValue(":login",$login,PDO::PARAM_STR);
    $req->bindValue(":password",$password,PDO::PARAM_STR);
    $req->execute();
    $result = $req->fetchAll(PDO::FETCH_ASSOC);
    if($result){
        
        $_SESSION['nom'] = $result['nomUtilisateur'];
        header("location:menu.php");
    }else{
        header("login.php");
    }
}
?>