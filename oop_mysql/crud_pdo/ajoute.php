<?php
    session_start();
    
    if(isset($_POST['btn'])){
        
        if(isset($_POST["nom"])&& !empty($_POST["nom"])
            && (isset($_POST["number"])&& !empty($_POST["number"]))
            && (isset($_POST["disponible"])&& !empty($_POST["disponible"]))) {
                
                    $nom = strip_tags($_POST["nom"]);
                    $number = strip_tags($_POST["number"]);
                    $dispo = strip_tags ($_POST["disponible"]);
                
                    $sql = 'INSERT INTO produit(nom,number ,disponible) VALUES (:nom, :number, :disponible)';
                    //la corespondance
                    $req = $con ->prepare($sql);
                    

                    $req->execute([
                        ':nom' => $nom,
                        ':number' => $number,
                        ':disponible' => $dispo
                    ]);
                    $_SESSION ['message'] = "Produit ajouter avec succes";
                    header('location:index.php');
            }else{
                $_SESSION ['error'] = 'Formulair incomplete';
            }
    } 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter des produit</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <h1>Ajouter des produit</h1>
    <?php
        if(!empty($_SESSION['error'])){
            echo'<div class="alert alert-danger" role="alert">'.$_SESSION['error'].'</div>';
            $_SESSION['error'] = '';
        }
    ?>
        <main class="container">
            <div class="row">
                <section>
                        <form method="post">
                            <div class="form-group">
                                <label for="nom">NOM:</label>
                                <input type="text" name="nom" id="nom" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="number">NOMBER</label>
                                <input type="number" name="number" id="number" class="form-control">
                            </div>
                             <div class="form-group">
                                <label for="dispo">DISPONIBLE:</label>
                                <input type="number" name="disponible" id="dispo" class="form-control">
                            </div>

                            <button class="btn btn-success" name="btn">Envoyer</button>

                        </form>
                </section>
            </div>
        </main>
</body>
</html>