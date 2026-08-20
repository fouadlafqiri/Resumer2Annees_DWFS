<?php
    require_once('connexion.php');
    if(isset($_POST['btn'])){
        $id     = $_POST['id']; 
        $nom    = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $email  = $_POST['email'];

        $req = "UPDATE visiteurs
                SET nom='$nom', prenom='$prenom', email='$email' 
                WHERE id_visiteur = $id";

        mysqli_query($con, $req);
        header("Location: affiche.php");
        exit;
    }
?>
