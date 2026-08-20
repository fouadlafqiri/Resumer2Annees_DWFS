<?php
function calculDivision($numerator,$denominator )  {
    
    if($denominator == 0){
        throw new Exception("Ne pas deviser sur 0",12);
    }else{
        echo "la results de {$numerator} / {$denominator} est : " . $numerator/ $denominator;
    }
}


if(isset($_POST['calcul'])){
    $numerator = strip_tags($_POST['numerator']);
    $denominator = strip_tags($_POST['denominator']);
    try{
        calculDivision( $numerator,$denominator);

    }catch(Exception $e){
        echo "message d'erreur : " . $e->getMessage();
        echo "<br>" . " Code d'erreur : " . $e->getCode();
        echo "<br>" . " Fchier  : " . $e->getFile();
        echo "<br>" . " La line : " . $e->getLine();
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
    <h1>Division de deux nombres</h1>
    <form method="post">
        <label for="numerator">Numérateur :</label>
        <input type="number" id="numerator" name="numerator" required>
        <br><br>
        <label for="denominator">Dénominateur :</label>
        <input type="number" id="denominator" name="denominator" required>
        <br><br>
        <input type="submit" value="Diviser" name="calcul">
</body>
</html>