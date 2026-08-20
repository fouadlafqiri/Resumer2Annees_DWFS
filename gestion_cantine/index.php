<?php
require_once "includes/session_check.php";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Cantine</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/main.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">🍽️ Gestion Cantine</a>

        <div class="ms-auto text-white">
            👤 <?= htmlspecialchars($_SESSION["user_name"]) ?>
            <a href="Authentification/logout.php" class="btn btn-outline-light btn-sm ms-3">Déconnexion</a>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <!-- Hero -->
    <div class="hero">
        <h1>Bienvenue dans la cantine 👋</h1>
        <p>Gérez vos commandes, consultez le menu et effectuez vos paiements facilement.</p>
    </div>

    <!-- Dashboard -->
    <div class="row g-4">

        <div class="col-md-3">
            <a href="Menu/" class="text-decoration-none text-dark">
                <div class="card dashboard-card text-center p-4">
                    <div class="icon text-primary"><i class="fa-solid fa-utensils"></i></div>
                    <h5 class="mt-3">Menu</h5>
                    <p>Voir les plats</p>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="Commande/" class="text-decoration-none text-dark">
                <div class="card dashboard-card text-center p-4">
                    <div class="icon text-success"><i class="fa-solid fa-cart-shopping"></i></div>
                    <h5 class="mt-3">Commande</h5>
                    <p>Passer commande</p>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="Paiement/" class="text-decoration-none text-dark">
                <div class="card dashboard-card text-center p-4">
                    <div class="icon text-warning"><i class="fa-solid fa-credit-card"></i></div>
                    <h5 class="mt-3">Paiement</h5>
                    <p>Payer la commande</p>
                </div>
            </a>
        </div>

        <div class="col-md-3">
            <a href="Historique/" class="text-decoration-none text-dark">
                <div class="card dashboard-card text-center p-4">
                    <div class="icon text-info"><i class="fa-solid fa-clock-rotate-left"></i></div>
                    <h5 class="mt-3">Historique</h5>
                    <p>Voir mes commandes</p>
                </div>
            </a>
        </div>

        <?php if ($_SESSION["user_role"] === "admin"): ?>
        <div class="col-md-3">
            <a href="Admin/admin.php" class="text-decoration-none text-dark">
                <div class="card dashboard-card text-center p-4 border-danger">
                    <div class="icon text-danger"><i class="fa-solid fa-user-shield"></i></div>
                    <h5 class="mt-3">Admin</h5>
                    <p>Gestion des plats</p>
                </div>
            </a>
        </div>
        <?php endif; ?>

    </div>

    <!-- Footer -->
    <div class="footer">
        <p>©️ <?= date("Y") ?> Gestion Cantine — Projet BTS</p>
    </div>

</div>

</body>
</html>