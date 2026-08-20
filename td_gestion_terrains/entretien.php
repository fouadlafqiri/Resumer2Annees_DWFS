<?php
    require_once("connexion.php");
    $requeteTerrain = "SELECT * FROM terrains";
    $resultTerrain = mysqli_query($connexion, $requeteTerrain);
    $terrain = mysqli_fetch_assoc($resultTerrain);
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <fieldset>
        <table>
            <tr>
                <td>Numero de terrain</td>
                <td>categorie de terrain</td>
            </tr>
            <?php
                while($terrain){
                    $idTarif = $terrain['idTarif'];
                    $requeteTarif = "SELECT categorie, prix FROM tarifs WHERE idTarif = $idTarif";
                    $resultTarif = mysqli_query($connexion, $requeteTarif);
                    $tarif = mysqli_fetch_assoc($resultTarif);
                    ?>

                    <tr>
                        <td><?php echo $terrain['idTerrain']?></td>
                        <td><?php echo $tarif['categorie']?></td>
                    </tr>
              <?php  } ?>
        </table>
    </fieldset>
</body>
</html>