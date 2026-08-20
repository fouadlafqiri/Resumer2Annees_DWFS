<?php
class NumeriqueException extends Exception {
    
}


class NegatifException extends Exception {
    
}

if(isset($_POST['verifNum'])){
    $number = strip_tags($_POST['number']);
    try {
        if(!is_numeric($number)) {
            throw new NumeriqueException("Le nombre doit etre numerique.",1);
        }
        if($number < 0) {
            throw new NegatifException("Le nombre doit etre positif.");
        }
        echo "La racine est egal : " . sqrt($number)  ;
    } catch (NumeriqueException $e) {
        echo "Message : " . $e->getMessage();
    } catch (NegatifException $e) {
        echo "Message : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Verification de numero :  </h1>
    <form method="post">
        <label for="number">Nombre :</label>
        <input type="text" id="number" name="number" required>
        <br><br>
        <input type="submit" value="Verifier" name="verifNum">
    </form>
</body>
</html>