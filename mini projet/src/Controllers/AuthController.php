<?php
namespace App\Controllers;

use App\Models\User;

class AuthController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function login()
    {
        if (isset($_POST['login'])) {

            $username = $_POST['username'] ;
            $password = $_POST['password'] ;

            $user = $this->userModel->verifyPassword($username, $password);

            if ($user) {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];

                header('Location:../public/index.php?action=login');
                exit;
            }

            $_SESSION['error'] = "Identifiants incorrects";
        }

        require __DIR__ . '/../../views/auth/login.php';
    }

    public function register()
    {
        if (isset($_POST['register'])) {

            $username = $_POST['username'] ;
            $password = $_POST['password'] ;

            if ($this->userModel->create($username, $password)) {
                $_SESSION['success'] = "Inscription réussie !";
                header('Location: ' . BASE_URL . '?action=login');
                exit;
            }
        }

        require __DIR__ . '/../../views/auth/register.php';
    }

    public function logout()
    {
        session_unset();
        session_destroy();

        header('Location: ' . BASE_URL . '?action=login');
        exit;
    }

    public static function requireAuth()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '?action=login');
            exit;
        }
    }
}
        