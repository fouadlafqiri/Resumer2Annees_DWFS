<?php
    require_once 'connexion.php';
    $sql = "SELECT * FROM locations l, clients c, films f WHERE l.idClient = c.idClient AND l.idFilm = f.idFilm ORDER BY l.dateLocation DESC";
    $req = $con->prepare($sql);
    $req->execute();
    $result = $req->fetchAll(PDO::FETCH_ASSOC);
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
    <h1>Listes de locations</h1>
    <table>
        <tr>
            <th>Date de locations</th>
            <th>Nom de Client</th>
            <th>Titre du Film</th>
        </tr>
        <?php
            if($result){
                foreach($result as $location){
                    echo '<tr>';
                    echo '<td>'.$location['dateLocation'].'</td>';
                    echo '<td>'.$location['nomClient'].'</td>';
                    echo '<td>'.$location['titreFilm'].'</td>';
                    echo '</tr>';
                }
            }else{
                echo '<tr><td colspan="3">Aucune location disponible</td></tr>';
            }
        ?>
    </table>
</body>
</html>