<?php
require_once("../connexion.php");

if (isset($_GET['id'])) {
    $idactualite = $_GET['id']; 
    $req = "DELETE FROM actualite WHERE idAcualite = $idactualite";
    mysqli_query($con, $req) or die(mysqli_error($con));

    header("Location: afficher_actualite.php?msg=supprime");
    exit();
} else {
    header("Location: afficher_actualite.php?msg=erreur");
    exit();
}
?>
