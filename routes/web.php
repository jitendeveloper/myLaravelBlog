<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;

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
Route::get('login', [AuthController::class, 'login']);

// Route::get('/myhome/{name}', function($name) {
//     return view('home', ['name' => $name]); // Pass data to view
// });

