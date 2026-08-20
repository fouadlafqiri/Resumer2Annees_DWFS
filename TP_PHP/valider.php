<?php
    require_once('connexion.php');
    if(isset($_POST['valider'])){
        $login=$_POST['login'];
         $pass=$_POST['pass'];
        $req="select * from utilisateurs where login='$login' and passwd='$pass'";
        $rs=mysqli_query($conn,$req) or die(mysqli_error());
 if($ligne_rs=mysqli_fetch_assoc($rs)){
  session_start();
  $_SESSION["autorise"]=1;
  $_SESSION["niveau"]=$ligne_rs['NIVEAU'];
  header("location:affiche.php");
  }
 else{
  session_start();
  $_SESSION["autorise"]=0;
  header("location:login.html");
  }
  mysqli_free_result($rs);
    }