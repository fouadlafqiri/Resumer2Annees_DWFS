<?php
include('includes/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);

    $sql = $conn->prepare("INSERT INTO users (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, ?)");
    $sql->execute([$nom, $prenom, $email, $password, $role]);
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Inscription - STUDYCLUB</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    body {
      background: #f8faff;
      font-family: 'Poppins', sans-serif;
    }
    .register-box {
      width: 380px;
      background: #fff;
      padding: 30px;
      margin: 100px auto;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      text-align: center;
    }
    .register-box h2 {
      color: #004aad;
      margin-bottom: 25px;
    }
    input, select {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    button {
      width: 100%;
      background: #004aad;
      color: white;
      border: none;
      padding: 12px;
      font-weight: bold;
      border-radius: 6px;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      background: #0071d3;
    }

    /* 🌟 Bouton Retour */
    .btn-retour {
      display: inline-block;
      margin-top: 20px;
      background: #00a859;
      color: white;
      padding: 10px 20px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 600;
      transition: 0.3s;
    }
    .btn-retour:hover {
      background: #00c46f;
    }

    a {
      display: inline-block;
      margin-top: 15px;
      color: #004aad;
      text-decoration: none;
    }
  </style>
</head>
<body>

  <div class="register-box">
    <h2>📝 Créer un compte</h2>

    <form method="POST">
      <input type="text" name="nom" placeholder="Nom" required>
      <input type="text" name="prenom" placeholder="Prénom" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
      <select name="role" required>
        <option value="etudiant">Étudiant</option>
        <option value="encadrant">Encadrant</option>
      </select>
      <button type="submit">S’inscrire</button>
    </form>

    <!-- 🔙 Bouton Retour -->
    <a href="login.php" class="btn-retour">⬅ Retour   Se connecter</a>

  </div>

</body>
</html>
