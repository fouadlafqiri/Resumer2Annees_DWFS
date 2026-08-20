<?php 



namespace Src\Controllers;
use Src\Models\UserModel;
class AuthController{
    public function login(){
        if($_POST){
            $utilisateur = new UserModel();
            $user = $utilisateur->findByEmail($_POST['email']);
            if($user && password_verify($_POST['password'],$user['password'])){
                $_SESSION['idUser'] = $user['id'];
                header("location:../../view/contacts/index.php"); 
            }
            header("../../public/index.php");
        }
        require "../../Views/login.php";
    }
    public function logout() {
        session_destroy();
        header("location:../../public/index.php");
    }
}

?>

