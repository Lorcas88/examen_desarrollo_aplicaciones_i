<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::middleware('auth', 'jwt')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->middleware('jwt')->name('logout');

    Route::get('/dashboard', \App\Http\Controllers\DashboardController::class)->name('dashboard');
    Route::resource('/usuarios', UserController::class);
    Route::resource('/productos', ProductoController::class);
    Route::resource('/clientes', ClienteController::class);
});