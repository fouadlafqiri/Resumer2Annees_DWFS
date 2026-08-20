<?php
    require_once("connexion.php");
    session_start();

    if(isset($_POST['submition'])){
        $name =  $_POST['fullName'];
        $clientType =  $_POST['clientType'];
        $phoneNumber =  $_POST['numero'];
        $user =  $_POST['username'];
        $password =  $_POST['motClé'];
        
        $sql = "INSERT INTO clients(nomClient, typeClient, telClient, login, motPasse) 
                VALUES('$name', '$clientType', '$phoneNumber', '$user', '$password')";

        $Rs= mysqli_query($conn, $sql);
        
        if($Rs){
            header("location:Authentification.php");
            exit();
        } else {
            $msg = "erreur d'inscription";
            header("location:inscription.php?$msg");
            exit();
        }
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="card-title text-center mb-4">
                            Inscription des clients
                        </h2>

                        
                        <form action="" method="post" class="needs-validation" novalidate>
                            <div class="mb-3">
                                <label for="fullName" class="form-label">
                                    <i class="bi bi-person"></i> Nom et prénom
                                </label>
                                <input type="text" class="form-control" id="fullName" name="fullName" 
                                       placeholder="Entrez votre nom complet" required>
                                <div class="invalid-feedback">
                                    Veuillez entrer votre nom
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="username" class="form-label">
                                    <i class="bi bi-person-circle"></i> Nom d'utilisateur
                                </label>
                                <input type="text" class="form-control" id="username" name="username" 
                                       placeholder="Choisissez un nom d'utilisateur" required>
                                <div class="invalid-feedback">
                                    Veuillez choisir un nom d'utilisateur
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="numero" class="form-label">
                                    <i class="bi bi-telephone"></i> Numéro de téléphone
                                </label>
                                <input type="text" class="form-control" id="numero" name="numero" 
                                       placeholder="Ex: 0612345678" required>
                                <div class="invalid-feedback">
                                    Veuillez entrer votre numéro de téléphone
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="motClé" class="form-label">
                                    <i class="bi bi-lock"></i> Mot de passe
                                </label>
                                <input type="password" class="form-control" id="motClé" name="motClé" 
                                       placeholder="Choisissez un mot de passe" required>
                                <div class="invalid-feedback">
                                    Veuillez entrer un mot de passe
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="clientType" class="form-label">
                                    <i class="bi bi-building"></i> Type de client
                                </label>
                                <select class="form-select" id="clientType" name="clientType" required>
                                <option value="0"> Entreprise ou établissement public</option>
                                <option value="1">groupe de particuliers</option>
                
                                </select>
                                <div class="invalid-feedback">
                                    Veuillez sélectionner un type de client
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" name="submition" class="btn btn-primary btn-lg">
                                    <i class="bi bi-check-circle"></i> S'inscrire
                                </button>
                            </div>
                            
                            <div class="text-center mt-3">
                                <p class="mb-0">Vous avez déjà un compte? 
                                    <a href="Authentification.php" class="text-decoration-none">Se connecter</a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
   
</body>
</html>