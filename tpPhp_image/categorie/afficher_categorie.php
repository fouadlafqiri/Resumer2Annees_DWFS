<?php 
    require_once('../connexion.php');
    session_start();
    $req = "SELECT * FROM categorie";
    $result = mysqli_query($con,$req)or die(mysqli_error());
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Affichage des categories</title>
</head>
<body>
    <?php
        
    ?>
    <table border="1">
        <tr>
            <td><h4>Nom de la categorie</h4></td>
            <td><h4>Description la categorie</h4></td>
        </tr>
    
    <?php
    
        while($row = mysqli_fetch_assoc($result)){?>
            <tr>
                <td><?php echo $row['name']?></td>
                 <td><?php echo $row['description']?></td>
            </tr>
       <?php }?>
       
    </table>
    <table>
        <tr>
            <td colspan="2"><a href="../menu.php">Retour a l'accueil</a></td>
       </tr>
    </table>
</body>
</html>