<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/Core/Autoloader.php';

App\Core\Autoloader::register();

$action = $_GET['action'] ?? 'login';

use App\Controllers\AuthController;
use App\Controllers\TaskController;
use App\Controllers\CategoryController;

switch ($action) {
    case 'register':
        $controller = new AuthController();
        $controller->register();
        break;

    case 'login':
        $controller = new AuthController();
        $controller->login();
        break;

    case 'logout':
        $controller = new AuthController();
        $controller->logout();
        break;

    case 'tasks':
        $controller = new TaskController();
        $controller->index();
        break;

    case 'task-create':
        $controller = new TaskController();
        $controller->create();
        break;

    case 'task-toggle':
        $controller = new TaskController();
        $controller->toggle();
        break;

    case 'task-delete':
        $controller = new TaskController();
        $controller->delete();
        break;

    case 'categories':
        $controller = new CategoryController();
        $controller->index();
        break;

    case 'category-create':
        $controller = new CategoryController();
        $controller->create();
        break;

    case 'category-delete':
        $controller = new CategoryController();
        $controller->delete();
        break;

    default:
        header('Location: ' . BASE_URL . '?action=login');
        exit;
}
?>