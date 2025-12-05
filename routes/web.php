<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
Route::resource('categories', CategoryController::class);
Route::prefix('products')->group(function () {
    Route::resource('/', ProductController::class);
});
Route::get('/', function () {
    return view('welcome');
});
Route::apiResource('tasks', TaskController::class);
