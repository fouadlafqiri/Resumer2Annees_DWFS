<?php
  require_once("connexion.php");
  session_start();

  $log = $_POST["login"];
  $pass = $_POST["password"];

  $req = "select * from utilisateurs where login = '$log' and passwd = '$pass'";
  $res = mysqli_query($con,$req);

  if ($row = mysqli_fetch_assoc($res)) {
    $_SESSION["autorise"]= 1;
    $_SESSION["Niveau"]= $row["niveau"];
    header("location:affiche.php");
  }else {
    $_SESSION["autorise"]= 0;
    header("location:login.html");
  }
?>