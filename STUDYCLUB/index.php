<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>STUDYCLUB | Plateforme de gestion des clubs étudiants</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a2f3c1e6f4.js" crossorigin="anonymous"></script>
  <style>
    /* 🌟 Hero Section */
    .hero {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 60px 8%;
      background: linear-gradient(120deg, #004aad, #0071d3);
      color: white;
      min-height: 85vh;
    }

    .hero-text {
      width: 55%;
    }

    .hero-text h1 {
      font-size: 2.8em;
      line-height: 1.2;
      font-weight: 700;
    }

    .hero-text span {
      color: #00ff88;
    }

    .hero-text p {
      font-size: 1.1em;
      margin: 20px 0 35px;
      color: #f1f1f1;
    }

    .btn-primary {
      background: #00a859;
      color: white;
      padding: 14px 25px;
      border-radius: 6px;
      font-weight: 600;
      text-decoration: none;
      transition: 0.3s;
    }

    .btn-primary:hover {
      background: #00c06f;
    }

    .btn-outline {
      color: white;
      border: 2px solid white;
      padding: 14px 25px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 600;
      margin-left: 15px;
      transition: 0.3s;
    }

    .btn-outline:hover {
      background: white;
      color: #004aad;
    }

    .hero-image {
      width: 40%;
      text-align: right;
    }

    .hero-image img {
      width: 95%;
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }

    /* 💡 Features */
    .features {
      padding: 80px 8%;
      text-align: center;
      background: #f8faff;
    }

    .features h2 {
      font-size: 2em;
      color: #004aad;
    }

    .cards {
      margin-top: 40px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px;
    }

    .feature-card {
      background: white;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      padding: 30px;
      transition: 0.3s;
    }

    .feature-card:hover {
      transform: translateY(-5px);
    }

    .feature-card i {
      font-size: 2em;
      color: #00a859;
      margin-bottom: 15px;
    }

    .feature-card h3 {
      color: #004aad;
      margin-bottom: 10px;
    }

    .feature-card p {
      color: #555;
      font-size: 14px;
    }

    /* 📞 Footer */
    footer {
      background: #002855;
      color: white;
      text-align: center;
      padding: 30px 10px;
    }

    footer a {
      color: #00ff88;
      text-decoration: none;
    }
  </style>
</head>
<body>

  <!-- 🌟 HERO SECTION -->
  <section class="hero">
    <div class="hero-text">
      <h1>Bienvenue sur <span>STUDYCLUB</span></h1>
      <p>Une plateforme moderne dédiée à la <strong>gestion des clubs étudiants</strong> : organisation, communication et innovation au sein de votre établissement.</p>
      <a href="login.php" class="btn-primary"><i class="fas fa-sign-in-alt"></i> Se connecter</a>
      <a href="register.php" class="btn-outline"><i class="fas fa-user-plus"></i> S’inscrire</a>
    </div>

    <div class="hero-image">
      <img src="assets/images/logo.png" alt="STUDYCLUB illustration">
    </div>
  </section>

  <!-- 💡 FEATURES SECTION -->
  <section class="features">
    <h2>Fonctionnalités Principales</h2>
    <div class="cards">
      <div class="feature-card">
        <i class="fas fa-users"></i>
        <h3>Gestion des Membres</h3>
        <p>Ajoutez, modifiez et suivez facilement les membres des clubs étudiants.</p>
      </div>
      <div class="feature-card">
        <i class="fas fa-calendar-alt"></i>
        <h3>Organisation d'Événements</h3>
        <p>Planifiez et suivez les ateliers, compétitions ou conférences en un clic.</p>
      </div>
      <div class="feature-card">
        <i class="fas fa-envelope"></i>
        <h3>Messagerie interne</h3>
        <p>Communiquez entre clubs et encadrants via une messagerie intégrée.</p>
      </div>
      <div class="feature-card">
        <i class="fas fa-chart-line"></i>
        <h3>Tableau de bord</h3>
        <p>Visualisez toutes les activités, statistiques et notifications en temps réel.</p>
      </div>
    </div>
  </section>

  <!-- 📞 FOOTER -->
  <footer>
    <p>© 2025 <strong>STUDYCLUB</strong> — Développé par <a href="#">Ayman Bounaouj</a> | BTS Développement Web Full Stack</p>
  </footer>

</body>
</html>
