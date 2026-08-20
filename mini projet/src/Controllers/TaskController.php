<?php
namespace App\Controllers;

use App\Models\Task;
use App\Models\Category;

class TaskController
{
    private $taskModel;
    private $categoryModel;

    public function __construct()
    {
        AuthController::requireAuth();
        $this->taskModel = new Task();
        $this->categoryModel = new Category();
    }

    public function index()
    {
        $tasks = $this->taskModel->getAllByUser($_SESSION['user_id']);
        $categories = $this->categoryModel->getAllByUser($_SESSION['user_id']);
        require __DIR__ . '/../../views/tasks/index.php';
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $categoryId = !empty($_POST['category_id']) ? $_POST['category_id'] : null;

            if (!empty($title)) {
                $this->taskModel->create($title, $_SESSION['user_id'], $categoryId);
            }
        }
        header('Location: ' . BASE_URL . '?action=tasks');
        exit;
    }

    public function toggle()
    {
        if (isset($_GET['id'])) {
            $this->taskModel->toggleCompleted($_GET['id'], $_SESSION['user_id']);
        }
        header('Location: ' . BASE_URL . '?action=tasks');
        exit;
    }

    public function delete()
    {
        if (isset($_GET['id'])) {
            $this->taskModel->delete($_GET['id'], $_SESSION['user_id']);
        }
        header('Location: ' . BASE_URL . '?action=tasks');
        exit;
    }
}
?>