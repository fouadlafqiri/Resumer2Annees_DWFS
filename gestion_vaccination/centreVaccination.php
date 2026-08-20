<?php
require_once 'connexion.php';

$citoyen = null;
$message = "";

if (isset($_POST['cnieCitoyen'])) {
    $cnie = trim($_POST['cnieCitoyen']);
    $sql = "SELECT c.*, ce.nomCentre, ce.adresseCentre, ce.villeCentre
            FROM citoyens c
            JOIN centres ce ON c.idCentre = ce.idCentre
            WHERE c.cnieCitoyen = :cnie";
    $req = $conn->prepare($sql);
    $req->execute(['cnie' => $cnie]);
    $citoyen = $req->fetch(PDO::FETCH_ASSOC);

    if (!$citoyen) {
        $message = "Aucun citoyen trouvé avec ce CNIE.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Centre de Vaccination</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow mx-auto" style="max-width:700px;">
        <div class="card-body">
            <h3 class="text-center mb-4">Recherche Centre de Vaccination</h3>
            <form method="POST">
                <div class="input-group mb-3">
                    <input type="text" name="cnieCitoyen" class="form-control" placeholder="Entrez votre CNIE" required>
                    <button class="btn btn-primary" type="submit">Rechercher</button>
                </div>
            </form>

            <?php if ($message){?>
                <div class="alert alert-warning text-center"><?= htmlspecialchars($message) ?></div>
            <?php } elseif ($citoyen){?>
                <h5>Informations du citoyen</h5>
                <ul>
                    <li><b>Nom :</b> <?= htmlspecialchars($citoyen['nomCit'] . ' ' . $citoyen['prenomCit']); ?></li>
                    <li><b>Adresse :</b> <?= htmlspecialchars($citoyen['adresseCit']); ?></li>
                    <li><b>Ville :</b> <?= htmlspecialchars($citoyen['villeCit']); ?></li>
                    <li><b>Activité :</b> <?= htmlspecialchars($citoyen['activiteCit']); ?></li>
                </ul>
                <h5 class="mt-4">Centre de vaccination</h5>
                <ul>
                    <li><b>Nom du centre :</b> <?= htmlspecialchars($citoyen['nomCentre']); ?></li>
                    <li><b>Adresse :</b> <?= htmlspecialchars($citoyen['adresseCentre']); ?></li>
                    <li><b>Ville :</b> <?= htmlspecialchars($citoyen['villeCentre']); ?></li>
                </ul>
            <?php }?> 
        </div>
    </div>
</div>
</body>
</html>
