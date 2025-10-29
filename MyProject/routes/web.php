<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use app\Http\Controllers\MyController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home', [MyController::class, 'home']);
Route::get('/about', [MyController::class, 'about']);
Route::get('/contact', [MyController::class, 'contact']);
Route::get('/posts', [MyController::class, 'posts']);

Route::resource('users', PostController::class);
Route::resource('books', PostController::class);