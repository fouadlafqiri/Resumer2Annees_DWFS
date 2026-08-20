<?php
    include "connexion.php";

    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $email = $_POST["email"];
        

$req = "INSERT INTO visiteurs(nom, prenom, email) Values('$nom','$prenom','$email')";
$resulta = mysqli_query($con,$req) or die(mysqli_error($con));

if(!$resulta){
echo"enregistremont non ajouter";

}else{
header ("location:affiche.php");
}
?>