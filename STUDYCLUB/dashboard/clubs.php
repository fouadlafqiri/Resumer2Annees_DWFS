<?php include('../includes/db.php'); include('../includes/header.php'); ?>

<main class="container">
  <h3>Gestion des clubs</h3>

  <form method="POST" class="form">
    <input type="text" name="nom_club" placeholder="Nom du club" required>
    <textarea name="description" placeholder="Description"></textarea>
    <button type="submit" name="ajouter">Créer un club</button>
  </form>

  <?php
  if(isset($_POST['ajouter'])){
    $nom = $_POST['nom_club'];
    $desc = $_POST['description'];
    $responsable = $_SESSION['id_user'];
    $stmt = $conn->prepare("INSERT INTO clubs(nom_club, description, responsable_id) VALUES(?,?,?)");
    $stmt->execute([$nom, $desc, $responsable]);
    echo "<p class='success'>✅ Club ajouté avec succès.</p>";
  }
  ?>

  <h4>Liste des clubs</h4>
  <table>
    <tr><th>Nom</th><th>Description</th><th>Date</th></tr>
    <?php
    $res = $conn->query("SELECT nom_club, description, date_creation FROM clubs");
    while($c = $res->fetch()){
      echo "<tr><td>{$c['nom_club']}</td><td>{$c['description']}</td><td>{$c['date_creation']}</td></tr>";
    }
    ?>
    
  </table>
<?php include('../includes/footer.php'); ?>

</main>
