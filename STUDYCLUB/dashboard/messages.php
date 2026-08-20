<?php include('../includes/db.php'); include('../includes/header.php'); ?>

<main class="container">
  <h3>💬 Messagerie interne</h3>

  <!-- 🔹 Formulaire d'envoi -->
  <form method="POST" class="form-container">
    <label for="destinataire">👤 Choisir un destinataire :</label>
    <select name="id_recepteur" required>
      <option value="">-- Sélectionnez un utilisateur --</option>
      <?php
      // afficher tous les utilisateurs sauf l'utilisateur connecté
      $res = $conn->query("SELECT id_user, prenom, nom, role FROM users WHERE id_user != {$_SESSION['id_user']}");
      while($u = $res->fetch()){
        echo "<option value='{$u['id_user']}'>{$u['prenom']} {$u['nom']} ({$u['role']})</option>";
      }
      ?>
    </select>

    <textarea name="contenu" placeholder="✏️ Écrire votre message ici..." required></textarea>
    <button type="submit" name="envoyer">📨 Envoyer</button>
  </form>

  <?php
  // 🔸 Envoi du message
  if (isset($_POST['envoyer'])) {
      $id_emetteur = $_SESSION['id_user'];
      $id_recepteur = $_POST['id_recepteur'];
      $contenu = trim($_POST['contenu']);

      if (!empty($contenu)) {
          $stmt = $conn->prepare("INSERT INTO messages (id_emetteur, id_recepteur, contenu) VALUES (?,?,?)");
          $stmt->execute([$id_emetteur, $id_recepteur, $contenu]);
          echo "<p class='success'>✅ Message envoyé avec succès.</p>";
      } else {
          echo "<p class='error'>⚠️ Veuillez écrire un message avant d’envoyer.</p>";
      }
  }
  ?>

  <!-- 🔹 Derniers messages reçus -->
  <div class="table-container">
    <h4>📥 Messages reçus</h4>
    <table>
      <tr><th>Expéditeur</th><th>Contenu</th><th>Date</th></tr>
      <?php
      $id_user = $_SESSION['id_user'];
      $sql = "SELECT u.nom, u.prenom, m.contenu, m.date_envoi 
              FROM messages m 
              JOIN users u ON u.id_user = m.id_emetteur 
              WHERE m.id_recepteur = ? 
              ORDER BY m.date_envoi DESC";
      $res = $conn->prepare($sql);
      $res->execute([$id_user]);
      if ($res->rowCount() == 0) {
          echo "<tr><td colspan='3'>📭 Aucun message reçu.</td></tr>";
      } else {
          while ($msg = $res->fetch()) {
              echo "<tr><td>{$msg['prenom']} {$msg['nom']}</td><td>{$msg['contenu']}</td><td>{$msg['date_envoi']}</td></tr>";
          }
      }
      ?>
    </table>
  </div>

  <?php include('../includes/footer.php'); ?>
</main>
