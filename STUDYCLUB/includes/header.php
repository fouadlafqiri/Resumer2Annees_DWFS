<?php session_start(); ?>
<link rel="stylesheet" href="../assets/css/style.css">
<aside class="sidebar">
  <h2>📘 STUDYCLUB</h2>
  <ul>
    <li><a href="dashboard.php">🏠 Tableau de bord</a></li>
    <li><a href="clubs.php">📚 Clubs</a></li>
    <li><a href="membres.php">👥 Membres</a></li>
    <li><a href="evenements.php">📅 Événements</a></li>
    <li><a href="messages.php">💬 Messages</a></li>
    <li><a href="settings.php">⚙️ Profil</a></li>
    <li><a href="../logout.php" class="logout">🚪 Déconnexion</a></li>
  </ul>
</aside>

<style>
.sidebar {
  width: 220px;
  background: var(--primary);
  color: white;
  position: fixed;
  top: 0;
  left: 0;
  bottom: 0;
  padding: 20px;
}

.sidebar h2 {
  text-align: center;
  color: var(--secondary);
}

.sidebar ul {
  list-style: none;
  padding: 0;
}

.sidebar ul li {
  margin: 20px 0;
}

.sidebar ul li a {
  color: white;
  text-decoration: none;
  display: block;
  padding: 10px;
  border-radius: 6px;
  transition: 0.2s;
}

.sidebar ul li a:hover {
  background: var(--secondary);
}
.container {
  margin-left: 250px;
  padding: 30px;
}
</style>
