<?php

use App\Autoloader;
use App\Core\Main;
  


define('ROOT',dirname(__DIR__));


// Register the Composer autoloader...
require ROOT.'/Autoloader.php';

// Bootstrap Laravel and handle the request...
Autoloader::register(); 
$app = new Main();
$app->start();
