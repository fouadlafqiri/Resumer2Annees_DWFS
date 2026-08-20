<?php
session_start();
    require_once'connexion.php';
    $sql = 'SELECT * FROM produit';
    // preparation de requet
    $req = $con->prepare($sql);
    
    $req->execute();

    $result = $req->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../bootstrap/css/bootstrap.min.css">
</head>
<body>
    <h1>Liste de produit</h1>
    <?php
        if(!empty($_SESSION['message'])){
            echo'<div class="alert alert-success" role="alert">'.$_SESSION['message'].'</div>';
            $_SESSION['message'] = '';
        }
    ?>
    <main class="container">
        <div class="row">
            <section>
                <table class="table">
                    <thead class="table-light">
                        <th>id</th>
                        <th>nom</th>
                        <th>number</th>
                        <th>disponible</th>
                        <th>Actions</th> 
                    </thead>
                    <tbody>
                        <?php
                            foreach ($result as $produit) {
                                ?>
                                <tr>
                                <td> <?= $produit['id'] ?></td>
                                <td><?= $produit['nom'] ?></td>
                                <td><?= $produit['number'] ?></td>
                                <td><?= $produit['disponible'] ?></td>
                                <td>
                                    <a href="detail.php?id=<?= $produit['id'] ?>" class="btn btn-success">voir</a>
                                    <a href="edit.php?id=<?= $produit['id'] ?>" class="btn btn-success">Edit</a>
                                    <a href="suppresion.php?id=<?= $produit['id'] ?>" class="btn btn-success">supprimer</a>
                                </td>

                                </tr>
                           <?php }?>
                    </tbody>
                </table>
                    <a href="ajoute.php" class="btn btn-primary">Ajouter un produit</a>
             </section>
        </div>
    </main>
</body>
</html>