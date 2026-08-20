<?php
require_once 'connexion.php';
if(isset($_POST['btn'])){
    $nomReal = strip_tags($_POST['nomReal']);
    $prenomReal = strip_tags($_POST['prenomReal']);
    $natioanlite = strip_tags($_POST['nationalite']);
    $sql = "INSERT INTO realisateurs (nomRealisateur,prenomRealisateur,nationalite) VALUES(:nomReal,:prenomReal,:natioanlite)";
    $req = $con->prepare($sql);
    $req->bindValue(':nomReal',$nomReal,PDO::PARAM_STR);
    $req->bindValue(':prenomReal',$prenomReal,PDO::PARAM_STR);
    $req->bindValue(':nationalite',$natioanlite,PDO::PARAM_STR);
    $result = $req->execute();
    if($result){
        header("location:menu.php");
    }else{
        echo "Erreur d'insertion";
        header("location:formAjoutReal.html");
    }
}
?>