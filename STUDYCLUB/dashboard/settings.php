<?php include('../includes/db.php'); include('../includes/header.php'); ?>

<main class="container">
  <h3>Paramètres du profil</h3>

  <form method="POST">
    <input type="text" name="nom" placeholder="Nouveau nom">
    <input type="password" name="mot_de_passe" placeholder="Nouveau mot de passe">
    <button type="submit" name="update">Mettre à jour</button>
  </form>

  <?php
  if(isset($_POST['update'])){
    $id = $_SESSION['id_user'];
    if(!empty($_POST['nom'])){
      $stmt = $conn->prepare("UPDATE users SET nom=? WHERE id_user=?");
      $stmt->execute([$_POST['nom'], $id]);
    }
    if(!empty($_POST['mot_de_passe'])){
      $pass = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
      $stmt = $conn->prepare("UPDATE users SET mot_de_passe=? WHERE id_user=?");
      $stmt->execute([$pass, $id]);
    }
    echo "<p class='success'>✅ Profil mis à jour.</p>";
  }
  ?>

</main>
