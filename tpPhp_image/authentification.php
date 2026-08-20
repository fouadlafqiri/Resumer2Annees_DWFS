<?php
    require_once("connexion.php");
    session_start();
    

?>
<?php
    if(isset($_POST['btn'])){
        $name = $_POST['name'];
        $password = $_POST['password'];
        $req = "SELECT * FROM users WHERE login='$name' AND password='$password'";
        $result = mysqli_query($con,$req) or die (mysqli_error($con));  
        if($row = mysqli_fetch_assoc($result)){
            header("location: menu.php");
        } else {
            header("location:authentification.php");
        }
    }
?>
 