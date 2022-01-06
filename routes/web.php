<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\User\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [AuthController::class, 'index'])->middleware('guest')->name('auth');
Route::post('/auth/check', [AuthController::class, 'login'])->middleware('guest')->name('auth.check');

Route::prefix('administrator')->group(function(){

    // Dashboard
    Route::prefix('dashboard')->middleware('can:read-dashboard')->group(function(){
        Route::get('', [DashboardController::class, 'index'])->name('dashboard');
    });

    // Users
    Route::prefix('users')->middleware('can:read-users')->group(function(){
        Route::get('', [UserController::class, 'index'])->name('users');
    });

});

Route::get('/error/fallback', function(){
    return view('errors.fallback');
});