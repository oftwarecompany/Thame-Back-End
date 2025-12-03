<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::prefix('api/v1')->group(base_path('routes/api.php'));
// Route::prefix('api/v2')->group(base_path('routes/api.php'));