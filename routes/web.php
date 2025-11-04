<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\Admin\LoginController as AdminLoginController;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

use PHPUnit\Framework\Attributes\Group;


Route::get('/', function () {
    return view('welcome');
});
Route::group(['prefix'=> 'Account'], function() {

    Route::group(['middleware' => 'guest'], function() {
        Route::get('Login', [LoginController::class, 'index'])->name('account.login');
        Route::get('Register', [LoginController::class, 'register'])->name('account.register');
        Route::post('Authenticate', [LoginController::class, 'authenticate'])->name('account.authenticate');
        Route::post('processRegister', [LoginController::class, 'processRegister'])->name('account.processRegister');
    });
    Route::group(['middleware' => 'auth'], function() {
        Route::post('Logout', [LoginController::class, 'logout'])->name('account.logout');
        Route::get('Dashboard', [DashboardController::class, 'index'])->name('account.dashboard');
    });
});


Route::group(['prefix'=> 'Admin'], function() {

    Route::group(['middleware' => 'admin.guest'], function() {
        Route::get('Login', [AdminLoginController::class, 'index'])->name('admin.login');
        Route::get('Register', [AdminLoginController::class, 'register'])->name('admin.register');
        Route::post('Authenticate', [AdminLoginController::class, 'authenticate'])->name('admin.authenticate');
        Route::post('processRegister', [AdminLoginController::class, 'processRegister'])->name('admin.processRegister');
    });
    Route::group(['middleware' => 'admin.auth'], function() {
        Route::post('Logout', [AdminLoginController::class, 'logout'])->name('admin.logout');
        Route::get('Dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    });
});
