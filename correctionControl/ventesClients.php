<?php
require_once 'connexion.php';
$sql = "SELECT * FROM ventes v JOIN livres l ON v.idLivre = l.idLivre ORDER BY v.dateVente DESC";
$req = $con->prepare($sql);
$req->execute();
$res = $req->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Historiques de ventes</h2>
    <table class="table table-light" border="1">
        <tr>
            <th>Date</th>
            <th>Client</th>
            <th>Titre de Livre</th>
        </tr>
        <?php 
        if($res){
            foreach($res as $result){?>
                <tr>
                    <td><?= $result['dateVente'] ?></td>
                    <td><?= $result['nomClient'] ?></td>
                    <td><?= $result['titre'] ?></td>
                </tr>
           <?php }
           }else{
            echo "<tr><td colspan='3'>Aucune Ventes pour le moment</td></tr>";
           }
        ?>
    </table>
</body>
</html>