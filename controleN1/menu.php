<?php 
require_once 'connexion.php';
session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=-, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2><?php echo 'Bienvenue' . $_SESSION['nom'] ?> !</h2>
    <h4>Menu de gestion</h4>
    <ul>
        <li><a href="formAjoutReal.html">Ajouter un film</a></li>
        <li><a href="#">Consulter les films</a></li>
        <li><a href="#">Ajouter des reaslisateurs</a></li>
        <li><a href="#">Consulter les reaslisateurs</a></li>
        <li><a href="#">Ajouter location</a></li>
        <li><a href="#">Consulter des locations</a></li>
    </ul>
    <div>
        <a href="logout.php">Se deconnecter</a>
    </div>
</body>
</html>