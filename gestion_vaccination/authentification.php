<?php
session_start();
require_once 'connexion.php';

if (isset($_POST['submit'])) {
    if (!empty($_POST['login']) && !empty($_POST['password'])) {
        $login = strip_tags($_POST['login']);
        $password = strip_tags($_POST['password']);

        $sql = "SELECT * FROM agentadmins WHERE login = ':login' AND motPass = :password";
        $req = $conn->prepare($sql);
        $req->bindValue(':log', $login, PDO::PARAM_STR);
        $req->bindValue(':pass', $password, PDO::PARAM_STR);
        $req->execute();

        $result = $req->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            $_SESSION['nomAgent'] = $result['nomAdm'];
            $_SESSION['prenomAgent'] = $result['prenomAdm'];
            header('Location: index.php');
            exit();
        } else {
            $_SESSION['error'] = "Login ou mot de passe incorrect !";
            header('Location: authentification.php');
            exit();
        }
    } else {
        $_SESSION['error'] = "Veuillez remplir tous les champs !";
        header(
        'Location: authentification.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authentification</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Authentification</h1>

        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error']; ?></div>
            <?php $_SESSION['error'] = ''; ?>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label for="login" class="form-label">Login :</label>
                <input type="text" name="login" id="login" class="form-control">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe :</label>
                <input type="password" name="password" id="password" class="form-control">
            </div>

            <input type="submit" name="submit" class="btn btn-success">
        </form>
    </div>
</body>
</html>
