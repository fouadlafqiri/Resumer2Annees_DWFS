<?php
namespace App\Controllers;

use App\Models\Category;

class CategoryController
{
    private $categoryModel;

    public function __construct()
    {
        AuthController::requireAuth();
        $this->categoryModel = new Category();
    }

    public function index()
    {
        $categories = $this->categoryModel->getAllByUser($_SESSION['user_id']);
        require __DIR__ . '/../../views/categories/index.php';
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            if (!empty($name)) {
                $this->categoryModel->create($name, $_SESSION['user_id']);
            }
        }
        header('Location: ' . BASE_URL . '?action=categories');
        exit;
    }

    public function delete()
    {
        if (isset($_GET['id'])) {
            $this->categoryModel->delete($_GET['id'], $_SESSION['user_id']);
        }
        header('Location: ' . BASE_URL . '?action=categories');
        exit;
    }
}
?>