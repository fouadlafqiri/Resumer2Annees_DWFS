<?php
    require_once("connexion.php");
    $requetereservations = "SELECT * FROM reservations";
    $result = mysqli_query($connexion,$requetereservations);
    $terrainreserves = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title> 
      <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
  </head>
    <body>
      <form method="post">
        <div class="container text-center">
          <div class="row">
            <div class="col">
              Date de Match : 
              <input type="date" name="date">
              l'Heure de Match :
              <input type="time" name="heure">
            </div>
            
          </div>
        </div>
        <div style="margin-left:70%;margin-top:-25px;" >
        <input type="submit" value="Afficher" name="btnAfficher" class="btn btn-primary">
        </div>
      </form>
      <br>
      <br>
      <h4>Lites des terrains reserves</h4>
      <table class="table table-striped">
    <thead>
    <tr>
        <th scope="col">ID TERRAIN</th>
        <th scope="col">Categorie de tarrain</th>
    </tr>
    </thead>
  <tbody>
        <tr>
      <?php
        while($terrainreserves){?>
            <td scope='col'> <?php $terrainreserves['idTerrain'] ?></td>
            <td scope='col'><?php $tarif['categorie']?></td>
              
        <?php
        }?>
      </tr>
    </tbody>
</table>
</body>
</html>