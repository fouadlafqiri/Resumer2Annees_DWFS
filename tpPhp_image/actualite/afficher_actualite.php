<?php
require_once ("../connexion.php");
    session_start();
    $actualite = null;
    $requete = "SELECT * FROM users";
    $results = mysqli_query($con,$requete) or die (mysqli_error($con));
    $_SESSION['niveau'] = null;

if (!isset($_POST['search'])) {
   
    $req = "SELECT * FROM actualite WHERE selected= 1";
    $rs = mysqli_query($con, $req);
}else{
    
    $mot = $_POST['mot_cle'];    
    
    $req = "SELECT * FROM actualite WHERE titreActualite LIKE '%$mot%'";
    $rs = mysqli_query($con, $req);

}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche Actualite</title>
</head>
<body>
    <h1>Recherche d'une actualite</h1>
    <form method="post">
        <input type="text" name="mot_cle" placeholder="Entrer un titre">
        <input type="submit" name="search" value="RECHERCHER">
    </form>

    <?php
        while ($actualite = mysqli_fetch_assoc($rs)) {
        ?>        
        <h2><span>Titre : </span><?php echo $actualite['titreActualite']; ?></h2>
        <h4><span>Id Actualite   : </span><h4 name="idActualite"><?php echo $actualite['idActualite']; ?></h4>

        <p><span>Date : </span> <?php echo $actualite['dateActualite']; ?></p>
        <p><span>Auteur : </span> <?php echo $actualite['auteur']; ?></p>
        <p><span>Resumer : </span> <?php echo $actualite['resumer']; ?></p>
        <?php if ($actualite['photo']) { ?>
           <div style="position:absolute;right:0;top:30px;"> <img src="../uploads/<?php echo $actualite['photo']; ?>" width="200"></div>
        <?php }
        } ?>
    <hr>
    <br>
    <br>
    
            <div><a href="delete_actualite.php?id=<?php echo $actualite ['idActualite']?>">Delete cette Actualite</a></div>
            <div><a href="update_actualite.php?id=<?php echo $actualite ['idActualite']?>">Mise a jour cette Actualite</a></div>
    
</body>
</html>
