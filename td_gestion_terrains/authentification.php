<?php
  require_once("connexion.php");
  session_start();
  if(isset($_POST['btnSubmit'])){
    $name = $_POST['name'];
    $password = $_POST['password'];
    $requete = "SELECT * FROM clients WHERE nomClient = $name AND motPasse = $password";
    
    $result = mysqli_query($connexion,$requete);
    
    if(mysqli_num_rows($result ) == 1){
      $_SESSION['id_client'] = $client['idClient'];
      $_SESSION['nom_client'] = $client['nomClient'];
      $message = "Bienvenue ".$client['nomClient'];
      header("location:terrainsreserves.php?$message");
      
    }else{
      $message = "Nom ou mot de passe incorrect";
      header("location:authentification.php?$message");
    }
  }
?>

<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AUTHENTIFICATION</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
</head>
<body>
<form  method="POST" >
<div class="mb-3">
    <label for="exampleInputEmail1" class="form-label" >Nom : </label>
    <input type="text" class="form-control" id="exampleInputEmail1" name="name">
</div>
<div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Mot de passe : </label>
    <input type="password" class="form-control" id="exampleInputPassword1" name="password">
</div>
<div>
    <a href="newClient.php" class="btn btn-primary">s'incrire</a>
  <input type="submit" name="btnSubmit" class="btn btn-primary" value="Envoyer">
</div>

</form>

</body>
</html>



