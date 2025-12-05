<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
Route::resource('categories', CategoryController::class);

Route::get('/', function () {
    return view('welcome');
});
