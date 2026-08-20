 <?php 
    require_once("../connexion.php");
    session_start();
    if(isset($_POST['btn'])){
    $nameCategorie = $_POST['name_categorie'];
    $decriptionCategorie = $_POST['description_categorie'];
    
    $req = "INSERT INTO categorie(name,description) Values('$nameCategorie','$decriptionCategorie')";
    $resulta = mysqli_query($con,$req) or die(mysqli_error($con));

    if(!$resulta){
    echo"enregistremont non ajouter";

    }else{
    header ("location:afficher_categorie.php");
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
    <form method ="post">
        <h1>Saisie d'une categorie : </h1>
        <table width="17%" border="1">
            <tr>
                <td>
                    Nom categorie:
                </td>
                <td>
                <input type="text" name="name_categorie">
                </td>
            </tr>
            <tr>
                <td>
                    Description:
                </td>
                <td>
                <textarea name="description_categorie"></textarea>
                </td>
            </tr>
            <tr>
                <td>
                <input type="submit" value="AJOUTER" name="btn">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>