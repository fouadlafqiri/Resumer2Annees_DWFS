<?php 
    require_once 'connexion.php';
    $sql = "SELECT  * FROM livres l  JOIN auteurs a ON l.idAuteur = a.idAuteur";
    $req = $con->prepare($sql); 
    $req->execute();
    $livres = $req->fetchAll(PDO::FETCH_ASSOC); 

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
   <table style="width:70%;" class="container table table-light"  border="1">
    <thead>
        <tr>
            <th>Titre</th>
            <th>Prix (DH)</th>
            <th>Auteur</th>
        </tr>
    </thead>

    <tbody>
        
        <?php 
        if($livres){
        foreach($livres as $livre){ ?>
        <tr>
            <td><?= $livre['titre'] ?></td>
            <td><?= $livre['prix'] ?></td>
            <td><?= $livre['nomAuteur'] . ' ' . $livre['prenomAuteur']?></td>
        </tr>
        <?php }
        }else{
            echo "<tr><td colspan='3' class='alert'> Aucune Enregistre </td></tr>" ;
        }?>
    </tbody>
</table>
</body>
</html>