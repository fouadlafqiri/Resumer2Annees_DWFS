<?php
    require_once('connexion.php');
    $id = $_GET['id'];
    $req = "Select * from visiteurs where id_visiteur = $id";
    $res = mysqli_query($con,$req);
    $row = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPDATE FROM DATABASE </title>
</head>
<body>
   <form action="modifier.php" method="get">

    <input type="hidden" name="id" value="<?php echo $row['id_visiteur']; ?>">

    <label for="">Nom:</label>
    <input type="text" placeholder="Nom..." name="nom" value="<?php echo $row['nom'] ?>" required>

    <label for="">Prenom:</label>
    <input type="text" placeholder="Prenom..." name="prenom" value="<?php echo $row['prenom'] ?>" required>

    <label for="">Email:</label>
    <input type="email" placeholder="Email..." name="email" value="<?php echo $row['email'] ?>" required>

    <button name="btn" value="send">Modifier</button>

</form>

</body>
</html>