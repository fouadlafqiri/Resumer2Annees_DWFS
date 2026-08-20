<?php
    session_start();
    if(isset($_GET['id']) ) {
        $id = $_GET['id'];
        
        require'connexion.php';
            $sql= 'SELECT * FROM produit WHERE id= :id';
            $req = $con->prepare($sql);
            $req-> bindValue(':id', $id, PDO::PARAM_INT);
            $req->execute();
            $produit = $req->fetch();
            if(!$produit){
                 $_SESSION['error'] = 'id inexistant';
                 header('location:index.php');
            }
    }else{
        $_SESSION['error']="URL INVALIDE";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Details</title>
    <link rel="stylesheet" href="../../bootstrap/css/bootstrap.min.css">
</head>
<body>
    
    <?php
        if(!empty($_SESSION['error'])){
            echo'<div class="alert alert-danger" role="alert">'.$_SESSION['error'].'</div>';
            $_SESSION['error'] = '';
        }
    ?>
    <h1>Detail du Produit <?= $produit['id']?></h1>
    <main class="container">
        <table class="table table-light">
            <tr>
                <th>ID Produit</th>
                <th>Nom Produit</th>
                <th>Quantite de Produit</th>
                <th>Disponible Produit</th>
            </tr>
            <tr>
                   <td> <?= $produit['id']?></td>
                    <td><?= $produit['nom']?></td>
                    <td><?= $produit['number']?></td>
                   <td><?= $produit['disponible']?></td>
            </tr>
        </table>
    </main>
</body>
</html>