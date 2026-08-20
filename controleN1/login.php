


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h2>Connexion</h2>
        <form action="verifLogin.php" method="post">
            <div class="form-control">
                <label for="login">Login</label>
                <input type="text" name="login" id="login" required>
            </div>
            <div class="form-control">
                <label for="password">Mot de passe</label>
                <input type="text" name="password" id="password" required>
            </div>
            <div class="form-control">
                <input type="submit" name="btn">
            </div>
        </form>
    </div>
</body>
</html>