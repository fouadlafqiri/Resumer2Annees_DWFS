<?php
namespace App\Core;

class Autoloader
{
    public static function register()
    {
        spl_autoload_register([__CLASS__, 'autoload']);
    }

    private static function autoload($class)
    {
        // Convertir le namespace en chemin de fichier
        // App\Controllers\AuthController -> src/Controllers/AuthController.php
        
        $class = str_replace('App\\', '', $class);
        $class = str_replace('\\', '/', $class);
        
        $file = __DIR__ . '/../' . $class . '.php';
        
        if (file_exists($file)) {
            require_once $file;
        }
    }
}   