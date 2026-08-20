<?php
require_once '../../src/Core/database.php';
session_start();

if(isset($_POST['register'])){
    if(isset($_POST['username']) && !empty($_POST['username'])
        && isset($_POST['password']) && !empty($_POST['password'])){
        
        $username = strip_tags($_POST['username']);
        $password = strip_tags($_POST['password']);
        
        $sqlCheck = "SELECT id FROM users WHERE username = :username";
        $checkReq = $connexion->prepare($sqlCheck);
        $checkReq->bindParam(":username", $username, PDO::PARAM_STR);
        $checkReq->execute();
        
        if($checkReq->fetch()){
            $_SESSION['error'] = "Ce nom d'utilisateur existe déjà !";
            header("Location: register.php");
            exit();
        }
        
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        // ✅ 3. Insérer le nouvel utilisateur
        $sql = "INSERT INTO users (username, password) VALUES (:username, :password)";
        $requete = $connexion->prepare($sql);
        $requete->bindParam(":username", $username, PDO::PARAM_STR);
        $requete->bindParam(":password", $password_hash, PDO::PARAM_STR);
        $result = $requete->execute();
        
        if($result){
            $_SESSION['message'] = "Compte créé avec succès ! Connectez-vous.";
            header("Location: login.php");
            exit(); 
        } else {  
            $_SESSION['error'] = "Erreur lors de l'enregistrement.";
            header("Location: register.php");
            exit();
        }
        
    } else {
        $_SESSION['error'] = "Veuillez remplir tous les champs !";
        header("Location: register.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="../../public/assets/bootstrap.min.css">
</head>
<body>
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                
                <h2 class="text-center mt-5">Créer un compte</h2>
                <form method="POST" class="mt-4">
                    
                    <!-- ✅ Affichage des erreurs -->
                    <?php if(!empty($_SESSION['error'])){ ?>
                        <div class="alert alert-danger text-center">
                            <?= $_SESSION['error']; ?>
                        </div>
                        <?php unset($_SESSION['error']); // Supprimer après affichage
                    } ?>
                    
                    <div class="mb-3">
                        <label for="username" class="form-label">Nom d'utilisateur</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Mot de passe</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    
                    <button type="submit" name="register" class="btn btn-success w-100">
                        Créer mon compte
                    </button>
                    
                    <br><br>
                    <a href="login.php" class="btn btn-primary w-100">
                        J'ai déjà un compte
                    </a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>