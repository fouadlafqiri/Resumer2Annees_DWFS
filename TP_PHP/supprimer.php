<?php
    require_once("connexion.php");
        $id = $_GET['id'];

        $req = "Delete from visiteurs where id_visiteur =$id";
        mysqli_query($con,$req);
        header("location:affiche.php");
?>