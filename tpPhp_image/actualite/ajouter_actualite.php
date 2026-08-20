<?php
    require_once("../connexion.php");
    
    $requete = 'SELECT * FROM categorie';
    $resultCat = mysqli_query($con,$requete);
    if(isset($_POST['ajouter'])){
        $titreActualite = $_POST['titreActualite'];
        $dateActualite = $_POST['dateActualite'];
        $auteurActualite = $_POST['auteurActualite'];
        $resumerActualite = $_POST['resumerActualite'];
        $detailActualite = $_POST['detailActualite'];
        $idCategorie = $_POST['idCat'];
        $selectActualite = isset($_POST['selectActualite']) ? 1 : 0;
        $imageActualite = $_FILES['imageActualite']['name'];
        move_uploaded_file($_FILES['imageActualite']['tmp_name'],"../uploads/".$imageActualite);
        
        ////////////////////////////////////////////////////////////////////////////
        // if(isset($_FILES['imageActualite']) && $_FILES['imageActualite']['error'] == 0){
        //     $photoActualite = $_FILES['imageActualite']['name'];                        
        //     $targetDir = "../uploads/";                                                 
        //     if(!is_dir($targetDir)) mkdir($targetDir, 0777, true); 
                                                                                        
        //     $targetFile = $targetDir . basename($photoActualite);                           
                                                                                            
        //     move_uploaded_file($_FILES['imageActualite']['tmp_name'], $targetFile);       
        // } else {                                                                          
        //     $photoActualite = null;                                                       
        // }                                                         
        /////////////////////////////////////////////////////////////////////////////
       $req = "INSERT INTO actualite (titreActualite, dateActualite, auteur, resumer, detail, selected, idCat,photo) 
                VALUES('$titreActualite','$dateActualite','$auteurActualite','$resumerActualite','$detailActualite','$selectActualite',$idCategorie,'$imageActualite')";
        
        $result = mysqli_query($con,$req) or die(mysqli_error($con));
    if(!$result){
        echo"enregistremont non ajouter";
    }else{
        header ("location:afficher_actualite.php");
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
    <form method="post" enctype="multipart/form-data">
        <table border="1">
            <tr>
                <td>Categorie</td>
                <td><select name="idCat">
                        <?php while ($cat = mysqli_fetch_assoc($resultCat)) {?>
                            <option value="<?php echo $cat['idCat']?>"><?php echo $cat['name']?></option>
                        <?php }?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Titre Actualite</td>
                <td><input type="text" name="titreActualite"></td>
            </tr>
            <tr>
                <td>Date Actualite</td>
                <td><input type="datetime-local" name="dateActualite"></td>
            </tr>
            <tr>
                <td>Auteur</td>
                <td><input type="text" name="auteurActualite"></td>
            </tr>
            <tr>
                <td>Resume</td>
                <td><input type="text" name="resumerActualite"></td>
            </tr>
            <tr>
                <td>Detail</td>
                <td><textarea name="detailActualite"></textarea></td>
            </tr>
            <tr>
                <td>Selectionne</td>
                <td><input type="checkbox" name="selectActualite"></td>
            </tr>
            <tr>
                <td>Photo</td>
                <td><input type="file" name="imageActualite"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="ajouter"></td>
            </tr>
        </table>
    </form>
</body>
</html>