 <?php
session_start();
if (!isset($_SESSION['nomAgent'])) {
    header("Location: authentification.php");
    exit();
}
?> 

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord - Gestion Vaccination</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="alert alert-success text-center">
             Bonjour <strong><?= htmlspecialchars($_SESSION['nomAgent']) . ' ' . $_SESSION['prenomAgent']; ?></strong> !
        </div>
        <h2 class="text-center mb-4">Tableau de bord - Gestion Vaccination</h2>

        <div class="row g-3 justify-content-center">
            <div class="col-md-3">
                <a href="formAjout.php" class="btn btn-primary w-100 p-3"> Ajouter un citoyen</a>
            </div>
            <div class="col-md-3">
                <a href="centreVaccination.php" class="btn btn-info w-100 p-3">Rechercher centre</a>
            </div>
            <div class="col-md-3">
                <a href="performanceVaccinateur.php" class="btn btn-success w-100 p-3"> Performance vaccinateurs</a>
            </div>
            <div class="col-md-3">
                <a href="logout.php" class="btn btn-danger w-100 p-3">Se déconnecter</a>
            </div>
        </div>
    </div>
</body>
</html>
