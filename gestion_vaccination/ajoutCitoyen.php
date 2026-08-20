<?php
session_start();

// Vérifier si l'agent est connecté
if (!isset($_SESSION['nomAgent'])) {
    header("Location: authentification.php");
    exit();
}

require_once 'connexion.php';

$erreur = null;
$succes = null;

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération des données du formulaire
    $cnieCitoyen = trim($_POST['cnieCitoyen'] ?? '');
    $nomCit = trim($_POST['nomCit'] ?? '');
    $prenomCit = trim($_POST['prenomCit'] ?? '');
    $adresseCit = trim($_POST['adresseCit'] ?? '');
    $villeCit = trim($_POST['villeCit'] ?? '');
    $activiteCit = trim($_POST['activiteCit'] ?? '');
    $dateNaissanceCit = $_POST['dateNaissanceCit'] ?? '';
    $exCovid = $_POST['exCovid'] ?? '';
    $idCentre = $_POST['idCentre'] ?? '';
    
    if (empty($cnieCitoyen) || empty($nomCit) || empty($prenomCit) || 
        empty($adresseCit) || empty($villeCit) || empty($activiteCit) || 
        empty($dateNaissanceCit) || empty($exCovid) || empty($idCentre)) {
        $erreur = "Tous les champs sont obligatoires";
    } else {
        try {
            // Vérifier si le CNIE existe déjà
            $sqlCheck = "SELECT cnieCitoyen FROM citoyens WHERE cnieCitoyen = :cnie";
            $stmtCheck = $conn->prepare($sqlCheck);
            $stmtCheck->bindParam(':cnie', $cnieCitoyen, PDO::PARAM_STR);
            $stmtCheck->execute();
            
            if ($stmtCheck->fetch()) {
                $erreur = "Ce numéro CNIE existe déjà dans la base de données";
            } else {
                // Insertion du citoyen dans la base de données
                $sql = "INSERT INTO citoyens (cnieCitoyen, nomCit, prenomCit, adresseCit, villeCit, activiteCit, dateNaissanceCit, exCovid, idCentre) 
                        VALUES (:cnie, :nom, :prenom, :adresse, :ville, :activite, :dateNaissance, :exCovid, :idCentre)";
                
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(':cnie', $cnieCitoyen, PDO::PARAM_STR);
                $stmt->bindParam(':nom', $nomCit, PDO::PARAM_STR);
                $stmt->bindParam(':prenom', $prenomCit, PDO::PARAM_STR);
                $stmt->bindParam(':adresse', $adresseCit, PDO::PARAM_STR);
                $stmt->bindParam(':ville', $villeCit, PDO::PARAM_STR);
                $stmt->bindParam(':activite', $activiteCit, PDO::PARAM_STR);
                $stmt->bindParam(':dateNaissance', $dateNaissanceCit, PDO::PARAM_STR);
                $stmt->bindParam(':exCovid', $exCovid, PDO::PARAM_STR);
                $stmt->bindParam(':idCentre', $idCentre, PDO::PARAM_INT);
                
                if ($stmt->execute()) {
                    $succes = "Citoyen ajouté avec succès !";
                } else {
                    $erreur = "Erreur lors de l'ajout du citoyen";
                }
            }
        } catch (PDOException $e) {
            $erreur = "Erreur lors de l'enregistrement : " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultat Ajout Citoyen</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h3>Résultat de l'ajout</h3>
                    </div>
                    <div class="card-body">
                        
                        <?php if ($succes): ?>
                            <div class="alert alert-success text-center" role="alert">
                                <h4 class="alert-heading">✓ Succès !</h4>
                                <p><?php echo htmlspecialchars($succes); ?></p>
                                <hr>
                                <div class="text-start">
                                    <p class="mb-2"><strong>CNIE :</strong> <?php echo htmlspecialchars($cnieCitoyen); ?></p>
                                    <p class="mb-2"><strong>Nom complet :</strong> <?php echo htmlspecialchars($prenomCit . ' ' . $nomCit); ?></p>
                                    <p class="mb-2"><strong>Ville :</strong> <?php echo htmlspecialchars($villeCit); ?></p>
                                    <p class="mb-0"><strong>Activité :</strong> <?php echo htmlspecialchars($activiteCit); ?></p>
                                </div>
                            </div>
                            
                            <div class="text-center mt-4">
                                <a href="formAjout.php" class="btn btn-primary">Ajouter un autre citoyen</a>
                                <a href="index.php" class="btn btn-secondary">Retour à l'accueil</a>
                            </div>
                            
                        <?php elseif ($erreur): ?>
                            <div class="alert alert-danger text-center" role="alert">
                                <h4 class="alert-heading">✕ Erreur !</h4>
                                <p><?php echo htmlspecialchars($erreur); ?></p>
                            </div>
                            
                            <div class="text-center mt-4">
                                <a href="formAjout.php" class="btn btn-primary">Réessayer</a>
                                <a href="index.php" class="btn btn-secondary">Retour à l'accueil</a>
                            </div>
                            
                        <?php else: ?>
                            <div class="alert alert-warning text-center" role="alert">
                                <p>Aucune donnée reçue. Veuillez remplir le formulaire.</p>
                            </div>
                            
                            <div class="text-center mt-4">
                                <a href="formAjout.php" class="btn btn-primary">Aller au formulaire</a>
                            </div>
                        <?php endif; ?>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>