<?php
include '../../src/Core/database.php';
session_start();    

if(isset($_POST['connexion'])){
    if(isset($_POST['username']) && !empty($_POST['username'])
        && isset($_POST['password']) && !empty($_POST['password'])
    ){
        $username = strip_tags($_POST['username']);
        $password = strip_tags($_POST['password']);
        
        $sql = "SELECT * FROM users WHERE username = :username";
        $requet = $connexion->prepare($sql);
        $requet->bindValue(':username', $username, PDO::PARAM_STR);
        $requet->execute();
        $result = $requet->fetch(PDO::FETCH_ASSOC); // fetch() au lieu de fetchAll()
        
        if($result && password_verify($password, $result['password'])){
            $_SESSION['nomuser'] = $result['username'];
            $_SESSION['user_id'] = $result['id']; // ⭐ Important pour les autres pages
            header("Location: ../../public/assets/index.php");
            exit();
        } else {
            $_SESSION['error'] = "Username ou mot de passe incorrect";
        }

    } else {
        $_SESSION['error'] = "Remplir tous les champs !";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../../public/assets/bootstrap.min.css">
</head>
<body>
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                
                <h2 class="text-center mt-5">Login</h2>
                <form method="POST" class="mt-4">
                    
                    <?php if(!empty($_SESSION['message'])){ ?>
                        <div class="alert alert-success text-center"><?= $_SESSION['message'];?></div>
                    <?php unset($_SESSION['message']); } ?>
                    
                    <?php if(!empty($_SESSION['error'])){ ?>
                        <div class="alert alert-danger text-center"><?= $_SESSION['error'];?></div>
                    <?php unset($_SESSION['error']); } ?>
                    
                    <div class="mb-3">
                        <label for="username" class="form-label">User Name</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <input type="submit" value="Login" name="connexion" class="btn btn-primary w-100">
                    <br><br>
                    <a href="register.php" class="btn btn-success w-100">Créer un compte!</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>