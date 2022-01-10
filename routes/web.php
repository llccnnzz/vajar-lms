<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Major\MajorController;
use App\Http\Controllers\Teacher\TeacherController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\ClassGroup\ClassGroupController;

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
Route::get('/', [AuthController::class, 'index'])->name('auth')->middleware('guest');

Route::prefix('auth')->group(function () {

    Route::post('check', [AuthController::class, 'login'])->name('auth.check')->middleware('guest');
    Route::get('logout', [AuthController::class, 'logout'])->name('auth.logout');

    // Route::prefix('forgot-password')->middleware('guest')->group(function () {
    //     Route::get('', [ForgotPasswordController::class, 'index'])->name('forgot-password.index');
    //     Route::post('', [ForgotPasswordController::class, 'sendVerificationMail']);
    // });

    // Route::prefix('reset-password')->middleware('guest')->group(function () {
    //     Route::get('{token}', [ResetPasswordController::class, 'index'])->name('reset-password.index');
    //     Route::post('{token}', [ResetPasswordController::class, 'resetPassword']);
    // });
});

Route::prefix('administrator')->middleware('auth')->group(function(){

    // Dashboard
    Route::prefix('dashboard')->middleware('can:read-dashboard')->group(function(){
        Route::get('', [DashboardController::class, 'index'])->name('dashboard');
    });

    // Users or
    Route::prefix('users')->middleware('can:read-users')->group(function(){
        Route::get('', [UserController::class, 'index'])->name('users');
        Route::get('getData', [UserController::class, 'getData'])->name('users.getData');
        Route::get('create', [UserController::class, 'create'])->middleware('can:create-users')->name('users.create');
        Route::post('store', [UserController::class, 'store'])->middleware('can:create-users')->name('users.store');
        Route::get('{user}/edit', [UserController::class, 'edit'])->middleware('can:update-users')->name('users.edit');
        Route::post('{user}/update', [UserController::class, 'update'])->middleware('can:update-users')->name('users.update');
        Route::delete('{user}/delete', [UserController::class, 'destroy'])->middleware('can:delete-users')->name('users.delete');
        Route::get('{user}/updateStatus', [UserController::class, 'updateStatus'])->middleware('can:update-users')->name('users.updateStatus');
    });
    // Majors
    Route::prefix('majors')->middleware('can:read-majors')->group(function(){
        Route::get('', [MajorController::class, 'index'])->name('majors');
        Route::get('getData', [MajorController::class, 'getData'])->name('majors.getData');
        Route::post('store', [MajorController::class, 'store'])->middleware('can:create-majors')->name('majors.store');
        Route::get('{major}/show', [MajorController::class, 'show'])->middleware('can:update-majors')->name('majors.edit');
        Route::post('{major}/update', [MajorController::class, 'update'])->middleware('can:update-majors')->name('majors.update');
        Route::delete('{major}/delete', [MajorController::class, 'destroy'])->middleware('can:delete-majors')->name('majors.delete');
        Route::get('{major}/updateStatus', [MajorController::class, 'updateStatus'])->middleware('can:update-majors')->name('majors.updateStatus');
    });

    Route::prefix('teacher')->middleware('can:read-teacher')->group(function(){
        Route::get('', [TeacherController::class, 'index'])->name('teacher');
        Route::get('getData', [TeacherController::class, 'getData'])->name('teacher.getData');
        Route::post('store', [TeacherController::class, 'store'])->middleware('can:create-teacher')->name('teacher.store');
        Route::get('{teacher}/show', [TeacherController::class, 'show'])->middleware('can:update-teacher')->name('teacher.edit');
        Route::get('{teacher}/detail', [TeacherController::class, 'show'])->middleware('can:detail-teacher')->name('teacher.detail');
        Route::post('{teacher}/update', [TeacherController::class, 'update'])->middleware('can:update-teacher')->name('teacher.update');
        Route::delete('{teacher}/delete', [TeacherController::class, 'destroy'])->middleware('can:delete-teacher')->name('teacher.delete');
        Route::get('{teacher}/updateStatus', [TeacherController::class, 'updateStatus'])->middleware('can:update-teacher')->name('teacher.updateStatus');
    });

    // Class groups
    Route::prefix('class-groups')->middleware('can:read-class-groups')->group(function(){
        Route::get('', [ClassGroupController::class, 'index'])->name('class-groups');
        Route::get('getData', [ClassGroupController::class, 'getData'])->name('class-groups.getData');
        Route::post('store', [ClassGroupController::class, 'store'])->middleware('can:create-class-groups')->name('class-groups.store');
        Route::get('{classGroup}/show', [ClassGroupController::class, 'show'])->middleware('can:update-class-groups')->name('class-groups.edit');
        Route::post('{classGroup}/update', [ClassGroupController::class, 'update'])->middleware('can:update-class-groups')->name('class-groups.update');
        Route::delete('{classGroup}/delete', [ClassGroupController::class, 'destroy'])->middleware('can:delete-class-groups')->name('class-groups.delete');
        Route::get('{classGroup}/updateStatus', [ClassGroupController::class, 'updateStatus'])->middleware('can:update-class-groups')->name('class-groups.updateStatus');
    });

});

Route::get('/error/fallback', function(){
    return view('errors.fallback');
});
