<?php
require_once 'connexion.php';

$req = "SELECT * FROM film";
$stmt = $con->prepare($req);
$stmt->execute();
$films = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<form method="post" class="w-50 mx-auto border p-3">
    <div class="mb-3">
        <label class="form-label">Titre du film</label>

        <select name="id_film" class="form-select" required>
            <?php foreach ($films as $film) { ?>
                <option value="<?= $film['id'] ?>">
                    <?= $film['titre'] ?> (<?= $film['place_disponible'] ?> places)
                </option>
            <?php } ?>
        </select>
    </div>

    <button type="submit" name="btn" class="btn btn-primary">
        Reserver
    </button>
</form>
</body>
</html> 