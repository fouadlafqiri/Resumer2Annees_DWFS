<?php 
include('../includes/db.php'); 
include('../includes/header.php'); 
?>

<main class="container">
  <h3>👥 Gestion des membres</h3>

  <!-- 🌟 Formulaire d'ajout -->
  <form method="POST" class="form">
    <select name="id_user" required>
      <option value="">-- Sélectionner un utilisateur --</option>
      <?php
      $users = $conn->query("SELECT id_user, nom, prenom FROM users ORDER BY nom ASC");
      while($u = $users->fetch()){
        echo "<option value='{$u['id_user']}'>{$u['nom']} {$u['prenom']}</option>";
      }
      ?>
    </select>

    <select name="id_club" required>
      <option value="">-- Sélectionner un club --</option>
      <?php
      $clubs = $conn->query("SELECT id_club, nom_club FROM clubs ORDER BY nom_club ASC");
      while($c = $clubs->fetch()){
        echo "<option value='{$c['id_club']}'>{$c['nom_club']}</option>";
      }
      ?>
    </select>

    <select name="role_membre">
      <option value="Membre">Membre</option>
      <option value="Président">Président</option>
      <option value="Secrétaire">Secrétaire</option>
    </select>

    <button type="submit" name="ajouter">Ajouter un membre</button>
  </form>

  <?php
  // 🔹 Traitement du formulaire
  if(isset($_POST['ajouter'])){
    $stmt = $conn->prepare("INSERT INTO membres (id_user, id_club, role_membre) VALUES (?,?,?)");
    $stmt->execute([$_POST['id_user'], $_POST['id_club'], $_POST['role_membre']]);
    echo "<p class='success'>✅ Membre ajouté avec succès !</p>";
  }
  ?>

  <hr>

  <!-- 🔹 Tableau des membres -->
  <h4>Liste des membres</h4>
  <table>
    <tr>
      <th>Nom</th>
      <th>Prénom</th>
      <th>Club</th>
      <th>Rôle</th>
      <th>Date d’adhésion</th>
    </tr>

    <?php
    $sql = "SELECT u.nom, u.prenom, c.nom_club, m.role_membre, m.date_adhesion
            FROM membres m
            JOIN users u ON u.id_user = m.id_user
            JOIN clubs c ON c.id_club = m.id_club
            ORDER BY m.date_adhesion DESC";
    $res = $conn->query($sql);

    if ($res->rowCount() > 0) {
      while ($m = $res->fetch()) {
        echo "<tr>
                <td>{$m['nom']}</td>
                <td>{$m['prenom']}</td>
                <td>{$m['nom_club']}</td>
                <td>{$m['role_membre']}</td>
                <td>{$m['date_adhesion']}</td>
              </tr>";
      }
    } else {
      echo "<tr><td colspan='5'>Aucun membre enregistré.</td></tr>";
    }
    ?>
  </table>
</main>
