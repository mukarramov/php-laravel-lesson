<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
use app\Http\Controllers\MyController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home', [MyController::class, 'home']);
Route::get('/about', [MyController::class, 'about']);
Route::get('/contact', [MyController::class, 'contact']);
Route::get('/posts', [MyController::class, 'posts']);

Route::resource('students', StudentController::class);
Route::resource('courses', CourseController::class);

// Custom routes for assigning courses
Route::get('/courses/{course}/students', [CourseController::class, 'showUsers'])->name('courses.users');
Route::post('/courses/{course}/assign/{student}', [CourseController::class, 'assignStudent'])->name('courses.assign');
