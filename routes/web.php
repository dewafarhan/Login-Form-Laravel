<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;    

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', fn () => view('auth.login'))->name('login');   
Route::post('/login', [AuthController::class, 'login']);

Route::group(['middleware' => ['auth', 'checkRole:customer']], function () {
    Route::get('/customer', fn () => 'Customer Page');
});
Route::group(['middleware' => ['auth']], function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/users', fn () => 'Users Page')->middleware('checkRole:admin,staff');
});
Route::get('/logout', [AuthController::class, 'logout']);