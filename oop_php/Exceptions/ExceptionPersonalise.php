<?php
class ExceptionPersonalise extends Exception {
    public function errorMessage() {
        $errorMsg = 'Erreur dans le fichier '.$this->getFile().' à la ligne '.$this->getLine().': <b>'.$this->getMessage().'</b> nest pas une adresse Email valide.';
        return $errorMsg;
    }

}


if(isset($_POST['verifEmail'])){
    $email = strip_tags($_POST['email']);

try {
    if(filter_var($email, FILTER_VALIDATE_EMAIL) === FALSE) {
        throw new ExceptionPersonalise($email);
    }
    echo "L'adresse email '$email' est valide.";
} catch (ExceptionPersonalise $e) {
    echo $e->errorMessage();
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
    <h1>Verification de l'email</h1>
    <form method="post">
        <label for="email">Email :</label>
        <input type="text" id="email" name="email" required>
        <br><br>
        <input type="submit" value="Vérifier" name="verifEmail">
    </form>
</body>
</html>