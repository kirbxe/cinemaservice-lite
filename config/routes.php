<?php

use App\Controllers\HomeController;
use App\Controllers\MovieController;
use App\Core\Router\Route;


return [
    Route::get('/home', [HomeController::class, 'index']),
    Route::get('/movies', [MovieController::class, 'index']),
    Route::get('/test', function(){
       echo 'test';
    }),
    Route::get('/admin/movies/add', [MovieController::class, 'addPage']),
    Route::post('/admin/movies/add', [MovieController::class, 'storeMovie'])

];
