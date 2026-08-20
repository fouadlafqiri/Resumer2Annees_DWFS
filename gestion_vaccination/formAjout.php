<?php
require_once 'connexion.php';

$centres = [];
try {
    $sql = "SELECT idCentre, nomCentre FROM centres ORDER BY nomCentre";
    $stmt = $conn->query($sql);
    $centres = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $centres = [];
    $loadCentresError = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Formulaire d'ajout citoyen</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="text-center text-primary mb-4">Ajouter un citoyen</h2>
        <form action="ajoutCitoyen.php" method="POST" class="border p-4 bg-white rounded shadow-sm">

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="cnieCitoyen" class="form-label">CNIE :</label>
                    <input type="text" name="cnieCitoyen" id="cnieCitoyen" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label for="nomCit" class="form-label">Nom :</label>
                    <input type="text" name="nomCit" id="nomCit" class="form-control" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="prenomCit" class="form-label">Prénom :</label>
                    <input type="text" name="prenomCit" id="prenomCit" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label for="adresseCit" class="form-label">Adresse :</label>
                    <input type="text" name="adresseCit" id="adresseCit" class="form-control" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="villeCit" class="form-label">Ville :</label>
                    <input type="text" name="villeCit" id="villeCit" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label for="activiteCit" class="form-label">Activité :</label>
                    <input type="text" name="activiteCit" id="activiteCit" class="form-control" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="dateNaissanceCit" class="form-label">Date de naissance :</label>
                    <input type="date" name="dateNaissanceCit" id="dateNaissanceCit" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label for="exCovid" class="form-label">A déjà eu le Covid ?</label>
                    <select name="exCovid" id="exCovid" class="form-control" required>
                        <option value="Oui">Oui</option>
                        <option value="Non">Non</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label for="idCentre" class="form-label">Centre de vaccination :</label>
                <select name="idCentre" id="idCentre" class="form-control" required>
                    <?php
                    if (!empty($centres)) {
                        foreach ($centres as $centre) {
                            $id = htmlspecialchars($centre['idCentre']);
                            $nom = htmlspecialchars($centre['nomCentre']);
                            echo "<option value=\"$id\">$nom</option>";
                        }
                    } else {
                        echo '<option value="">Aucun centre disponible</option>';
                    }
                    ?>
                </select>
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary">Ajouter</button>
                <a href="index.php" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>
