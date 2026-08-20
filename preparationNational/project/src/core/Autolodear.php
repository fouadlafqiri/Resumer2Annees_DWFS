<?php

namespace core;
class Autolodear
{
    public static function register(){
        spl_autoload_register([__CLASS__, 'autoLoad']);
    }
    public static function autoLoad($class){
        $class = str_replace(__NAMESPACE__.'\\', '', $class);
        $class = str_replace(__NAMESPACE__.'\\','/',$class);   
        if(file_exists(__DIR__.'/' . $class . '.php')){
            require __DIR__ .'/' .$class . '.php';
        }
    }   

}