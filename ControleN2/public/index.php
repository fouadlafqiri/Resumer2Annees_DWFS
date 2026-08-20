<?php
session_start();

require '../src/Core/Autoloader.php';
App\src\Core\Autoloader::register();

use Src\Controllers\AuthController;
use Src\Controllers\ContactController;

$action = $_GET['action'] ?? 'login';

switch ($action) {
    case 'contacts':
        (new ContactController())->afficheContacts();
        break;
    case 'addContact':
        (new ContactController())->add();   
        break;
    case 'deleteContact':
        (new ContactController())->delete();
        break;
    case 'logout':
        (new AuthController())->logout();
        break;
    default:
        (new AuthController())->login();
}
