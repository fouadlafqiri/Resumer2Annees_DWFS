<?php

use Illuminate\Support\Facades\Route;


Route::get('/',function(){

    return view('welcome',[
        'nom' => 'fouad'
    ]);
});
// Route::get('/', function () {
//     return view('welcome');
// });


// Route::get('/hhh',function ()  {
//     return view('test');
// });


?>