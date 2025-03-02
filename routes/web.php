<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::view('/', 'home');

Route::get('users', [UserController::class, 'show']);
Route::get('/add-user', [UserController::class, 'add_user']);
Route::post('/add-user', [UserController::class, 'add_user']);
Route::get('edit-user/{id}', [UserController::class, 'edit_user']);
Route::post('update-user/{id}', [UserController::class, 'update_user']);
Route::get('delete-user/{id}', [UserController::class, 'delete_user']);
Route::get('login', [AuthController::class, 'login']);

// Route::view('students', 'students');
Route::get('students', [StudentController::class, 'index']);
Route::get('add-student', [StudentController::class, 'add_student']);
Route::post('add-student', [StudentController::class, 'add_student']);
Route::get('edit-student/{id}', [StudentController::class, 'edit_student']);
Route::post('update-student/{id}', [StudentController::class, 'update_student']);
Route::get('delete-student/{id}', [StudentController::class, 'delete_student']);

// Route::get('/myhome/{name}', function($name) {
//     return view('home', ['name' => $name]); // Pass data to view
// });

