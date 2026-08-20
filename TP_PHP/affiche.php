<?php
session_start();
if($_SESSION["autorise"]==1){ ?>

<?php 
    require_once('connexion.php');
?>
<?php
    $req = "SELECT * FROM visiteurs";
    $rs = mysqli_query($con,$req)or die(mysqli_error());
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>list des visiteurs</title>
</head>
<body>
    <h1>Liste des visiteurs</h1>
    <table border="1" width="75%">
        <tr>
            <th>ID_VISITEURS</th>
            <th>Nom</th>
            <th>Prenom</th>
            <th>Email</th>
        </tr>
        <?php
          while($row = mysqli_fetch_assoc($rs)){?>
                <tr>
                    <td><?php echo $row ['id_visiteur']?></td>
                    <td><?php echo $row ['nom']?></td>
                    <td><?php echo $row ['prenom']?></td>
                    <td><?php echo $row ['email']?></td>
                    
                    <?php
                        if ($_SESSION['Niveau']==0) {?>
                        <td><a href="supprimer.php?id=<?php echo $row ['id_visiteur']?>">Supprimer</a></td>
                        <td><a href="edit.php?id=<?php echo $row ['id_visiteur']?>">Edit</a></td>
                            
                        <?php } ?>
                </tr>
          <?php } ?>
    </table>
</body>
</html>

<?php 
  mysqli_free_result($rs);
?>
<?php }
 else{
  header("location:login.html");
  }
  ?>
  <?php
    session_destroy();
  ?>
