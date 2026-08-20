<?php 

namespace controllers;

use core\User;

class AuthController{
    public function login(){
        $user = new User();
        $name = $user->findByName($_POST['name']);
        if($name && password_verify($_POST['password'],$name['password'])){
            $_SESSION['name'] = $name['name'];
            header("location:../view/tasks.php");
        }
        header("../views/auth/login.php");
    }
    public function register(){
        if(isset($_POST['submit'])){
            $user = new User();
            $name = strip_tags($_POST['name']);
            $password = strip_tags($_POST['password']);
            $user->register($name,$password);
        }
    }
    public function logout()  {
        session_destroy();
        header("location:../views/auth/login.php");
        
    }
}