<?php
session_start();
include('includes/db.php');

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $email = trim($_POST['email']);
  $password = trim($_POST['mot_de_passe']);

  if (empty($email) || empty($password)) {
    $message = "⚠️ Veuillez remplir tous les champs.";
  } else {
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['mot_de_passe'])) {
      $_SESSION['id_user'] = $user['id_user'];
      $_SESSION['nom'] = $user['nom'];
      $_SESSION['prenom'] = $user['prenom'];
      $_SESSION['role'] = $user['role'];
      header("Location: dashboard/dashboard.php");
      exit;
    } else {
      $message = "❌ Identifiants incorrects. Veuillez réessayer.";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion - STUDYCLUB</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    body {
      background: #f8faff;
      font-family: 'Poppins', sans-serif;
    }
    .login-box {
      width: 380px;
      background: #fff;
      padding: 30px;
      margin: 100px auto;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      text-align: center;
    }
    .login-box h2 {
      color: #004aad;
      margin-bottom: 25px;
    }
    input {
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
    .msg {
      color: red;
      margin-top: 10px;
    }
    a {
      display: inline-block;
      margin-top: 15px;
      color: #004aad;
      text-decoration: none;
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
  </style>
</head>
<body>

  <div class="login-box">
    <h2>🔐 Connexion à STUDYCLUB</h2>

    <?php if(!empty($message)): ?>
      <p class="msg"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST">
      <input type="email" name="email" placeholder="Adresse email" required>
      <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
      <button type="submit">Se connecter</button>
    </form>

    <a href="register.php">Pas de compte ? S’inscrire</a>

    <!-- 🔙 Bouton Retour -->
    <a href="index.php" class="btn-retour">⬅ Retour à l'accueil</a>
  </div>

</body>
</html>
