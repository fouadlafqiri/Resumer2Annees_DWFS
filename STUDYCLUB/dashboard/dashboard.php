<?php
session_start();
include('../includes/db.php');

// Vérification de la session
if (!isset($_SESSION['id_user'])) {
  header("Location: ../login.php");
  exit;
}

// Variables de session
$role = $_SESSION['role'] ?? 'Utilisateur';
$nom = $_SESSION['nom'] ?? '';
$prenom = $_SESSION['prenom'] ?? '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Tableau de bord - STUDYCLUB</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  display: flex;
  height: 100vh;
  background: #f4f7ff;
}

/* --- SIDEBAR --- */
.sidebar {
  width: 230px;
  background: #004aad;
  color: white;
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  padding: 20px 15px;
  box-shadow: 2px 0 10px rgba(0,0,0,0.1);
}

.sidebar h2 {
  font-size: 20px;
  font-weight: 700;
  margin-bottom: 30px;
  text-align: left;
  width: 100%;
}

.sidebar a {
  color: white;
  text-decoration: none;
  font-size: 15px;
  margin: 8px 0;
  display: block;
  width: 100%;
  padding: 8px 10px;
  border-radius: 6px;
  transition: 0.3s;
}

.sidebar a:hover {
  background: rgba(255,255,255,0.2);
}

/* --- MAIN --- */
.main-content {
  flex: 1;
  padding: 30px 40px;
  overflow-y: auto;
}

.main-content h3 {
  color: #004aad;
  margin-bottom: 10px;
}

.main-content p {
  color: #555;
  margin-bottom: 35px;
}

/* --- CARDS --- */
.cards {
  display: flex;
  gap: 25px;
  flex-wrap: wrap;
  justify-content: center;
}

.card {
  background: #fff;
  width: 220px;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
  text-align: center;
  transition: 0.3s;
}

.card:hover {
  transform: translateY(-5px);
}

.card h4 {
  color: #002855;
  margin: 0;
  font-size: 18px;
}

.card p {
  font-size: 26px;
  font-weight: 600;
  color: #00a859;
  margin-top: 10px;
}

/* --- TABLE --- */
.events {
  margin-top: 40px;
}

.events h4 {
  color: #002855;
  margin-bottom: 10px;
}

table {
  width: 90%;
  margin: 0 auto;
  border-collapse: collapse;
  background: #fff;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

th {
  background: #004aad;
  color: white;
  padding: 12px;
}

td {
  text-align: center;
  padding: 10px;
  border: 1px solid #eee;
}

tr:nth-child(even) {
  background: #f3f6ff;
}
</style>
</head>

<body>

<!-- 🔹 Sidebar -->
<div class="sidebar">
  <h2>📘 STUDYCLUB</h2>
  <a href="#">🏠 Tableau de bord</a>
  <a href="clubs.php">📚 Clubs</a>
  <a href="membres.php">👥 Membres</a>
  <a href="evenements.php">📅 Événements</a>
  <a href="messages.php">💬 Messages</a>
  <a href="settings.php">⚙️ Profil</a>
  <a href="../logout.php">🚪 Déconnexion</a>
</div>

<!-- 🔹 Contenu principal -->
<div class="main-content">
  <h3>Bienvenue, <?php echo htmlspecialchars("$prenom $nom ($role)"); ?> 👋</h3>
  <p>Voici un aperçu global de la plateforme.</p>

  <!-- Cartes statistiques -->
  <section class="cards">
    <div class="card">
      <h4>📚 Total Clubs</h4>
      <?php
      $count = $conn->query("SELECT COUNT(*) FROM clubs")->fetchColumn();
      echo "<p>$count</p>";
      ?>
    </div>

    <div class="card">
      <h4>👥 Membres inscrits</h4>
      <?php
      $count = $conn->query("SELECT COUNT(*) FROM membres")->fetchColumn();
      echo "<p>$count</p>";
      ?>
    </div>

    <div class="card">
      <h4>📅 Événements à venir</h4>
      <?php
      $count = $conn->query("SELECT COUNT(*) FROM evenements WHERE statut='à venir'")->fetchColumn();
      echo "<p>$count</p>";
      ?>
    </div>
  </section>

  <!-- Tableau des événements -->
  <section class="events">
    <h4>🗓️ Prochains événements</h4>
    <table>
      <tr><th>Titre</th><th>Date</th><th>Statut</th></tr>
      <?php
      $stmt = $conn->query("SELECT titre, date_event, statut FROM evenements ORDER BY date_event ASC LIMIT 3");
      while ($r = $stmt->fetch()) {
        echo "<tr><td>{$r['titre']}</td><td>{$r['date_event']}</td><td>{$r['statut']}</td></tr>";
      }
      ?>
    </table>
  </section>
</div>

</body>
</html>
