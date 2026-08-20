<?php include('../includes/db.php'); include('../includes/header.php'); ?>

<main class="container">
  <h3>Gestion des événements</h3>
  <form method="POST" class="form">
    <input type="text" name="titre" placeholder="Titre" required>
    <textarea name="description" placeholder="Description"></textarea>
    <input type="date" name="date_event" required>
    <select name="statut">
      <option value="à venir">À venir</option>
      <option value="terminé">Terminé</option>
    </select>
    <button type="submit" name="ajouter">Ajouter</button>
  </form>

  <?php
  if(isset($_POST['ajouter'])){
    $stmt = $conn->prepare("INSERT INTO evenements (titre, description, date_event, statut) VALUES (?,?,?,?)");
    $stmt->execute([$_POST['titre'], $_POST['description'], $_POST['date_event'], $_POST['statut']]);
    echo "<p class='success'>✅ Événement ajouté avec succès.</p>";
  }
  ?>

  <h4>Liste des événements</h4>
  <table>
    <tr><th>Titre</th><th>Date</th><th>Statut</th></tr>
    <?php
    $res = $conn->query("SELECT titre, date_event, statut FROM evenements ORDER BY date_event DESC");
    while($e = $res->fetch()){
      echo "<tr><td>{$e['titre']}</td><td>{$e['date_event']}</td><td>{$e['statut']}</td></tr>";
    }
    ?>
  </table>
  <?php include('../includes/footer.php'); ?>

</main>
