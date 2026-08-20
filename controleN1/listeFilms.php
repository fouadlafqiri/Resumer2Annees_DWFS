<?php
require_once 'connexion.php';
$sql = "SELECT f.titreFilm, f.duree, r.nomRealisateur, r.prenomRealisateur 
        FROM films f 
        JOIN realisateurs r ON f.idRealisateur = r.idRealisateur";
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
</head>
<body>
    <h1>Catalogue Films</h1>
    <table class="table table-light">
        <tr>
            <th>Titre</th>
            <th>Duree (min)</th>
            <th>Nom de realisateurs</th>
            <th>Prenom de realisateurs</th>
        </tr>
        <?php
        if($result){
            foreach($result as $film){
                echo '<tr>';
                echo '<td>'.$film['titreFilm'].'</td>';
                echo '<td>'.$film['dureeFilm'].'</td>';
                echo '<td>'.$film['nomRealisateur'].'</td>';
                echo '<td>'.$film['prenomRealisateur'].'</td>';
                echo '</tr>';
          
            }
            }else{
                echo '<tr><td colspan="4">Aucun film disponible</td></tr>';
            }
        ?>
    </table>
</body>
</html>