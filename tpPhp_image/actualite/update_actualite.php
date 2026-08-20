<?php
    require_once('../connexion.php');

    if(isset($_POST['btn'])){
        
        $resumerActualite = $_POST['resumerActualite'];
        $req = "UPDATE actualite
                SET titreActualite = '$titreActualite', dateActualite = '$dateActualite',auteur = '$auteurActualite',resumer = '$resumerActualite';
                WHERE idActualite = '$idActualite'";
        $res = mysqli_query($con,$req);
        
        header("location:afficher_actualite.php");

}?>
        
