<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ClassGroup\ClassGroupController;
use App\Http\Controllers\Classroom\ClassroomController;
use App\Http\Controllers\Dashboard\AdminDashboardController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\StudentDashboardController;
use App\Http\Controllers\Dashboard\TeacherDashboardController;
use App\Http\Controllers\Major\MajorController;
use App\Http\Controllers\Role\RoleController;
use App\Http\Controllers\Setting\SettingController;
use App\Http\Controllers\StudentClass\DetailStudentClassController;
use App\Http\Controllers\StudentClass\StudentClassController;
use App\Http\Controllers\StudyYear\StudyYearController;
use App\Http\Controllers\Subject\SubjectController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Teacher\TeacherController;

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
Route::middleware('maintenance')->group(function () {
    // Dashboard
    Route::prefix('dashboard')->middleware('can:read-dashboard')->group(function () {
        Route::get('', [DashboardController::class, 'checkRoute'])->name('dashboard');
    });
    Route::prefix('administrator')->middleware('auth')->group(function () {
        // Dashboard
        Route::prefix('dashboard')->middleware('can:read-dashboard')->group(function () {
            Route::get('', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        });

        // Users 
        Route::prefix('users')->middleware('can:read-users')->group(function () {
            Route::get('', [UserController::class, 'index'])->name('users');
            Route::get('getData', [UserController::class, 'getData'])->name('users.getData');
            Route::get('create', [UserController::class, 'create'])->middleware('can:create-users')->name('users.create');
            Route::post('store', [UserController::class, 'store'])->middleware('can:create-users')->name('users.store');
            Route::get('{user}/edit', [UserController::class, 'edit'])->middleware('can:update-users')->name('users.edit');
            Route::post('{user}/update', [UserController::class, 'update'])->middleware('can:update-users')->name('users.update');
            Route::delete('{user}/delete', [UserController::class, 'destroy'])->middleware('can:delete-users')->name('users.delete');
            Route::get('{user}/updateStatus', [UserController::class, 'updateStatus'])->middleware('can:update-users')->name('users.updateStatus');
        });

        // Roles
        Route::prefix('roles')->middleware('can:read-roles')->group(function () {
            Route::get('/', [RoleController::class, 'index'])->name('roles');
            Route::get('/getData', [RoleController::class, 'getData'])->name('roles.getData');
            Route::get('/{role}/change-permission', [RoleController::class, 'show'])->name('roles.change-permission')->middleware('can:change-permissions');
            Route::post('/{role}/update-permission', [RoleController::class, 'changePermission'])->name('roles.update-permission')->middleware('can:change-permissions');
        });

        // Majors
        Route::prefix('majors')->middleware('can:read-majors')->group(function () {
            Route::get('', [MajorController::class, 'index'])->name('majors');
            Route::get('getData', [MajorController::class, 'getData'])->name('majors.getData');
            Route::post('store', [MajorController::class, 'store'])->middleware('can:create-majors')->name('majors.store');
            Route::get('{major}/show', [MajorController::class, 'show'])->middleware('can:update-majors')->name('majors.edit');
            Route::post('{major}/update', [MajorController::class, 'update'])->middleware('can:update-majors')->name('majors.update');
            Route::delete('{major}/delete', [MajorController::class, 'destroy'])->middleware('can:delete-majors')->name('majors.delete');
            Route::get('{major}/updateStatus', [MajorController::class, 'updateStatus'])->middleware('can:update-majors')->name('majors.updateStatus');
        });
        // Class groups
        Route::prefix('class-groups')->middleware('can:read-class-groups')->group(function () {
            Route::get('', [ClassGroupController::class, 'index'])->name('class-groups');
            Route::get('getData', [ClassGroupController::class, 'getData'])->name('class-groups.getData');
            Route::post('store', [ClassGroupController::class, 'store'])->middleware('can:create-class-groups')->name('class-groups.store');
            Route::get('{classGroup}/show', [ClassGroupController::class, 'show'])->middleware('can:update-class-groups')->name('class-groups.edit');
            Route::post('{classGroup}/update', [ClassGroupController::class, 'update'])->middleware('can:update-class-groups')->name('class-groups.update');
            Route::delete('{classGroup}/delete', [ClassGroupController::class, 'destroy'])->middleware('can:delete-class-groups')->name('class-groups.delete');
            Route::get('{classGroup}/updateStatus', [ClassGroupController::class, 'updateStatus'])->middleware('can:update-class-groups')->name('class-groups.updateStatus');
        });
        // Study year
        Route::prefix('study-years')->middleware('can:read-study-years')->group(function () {
            Route::get('', [StudyYearController::class, 'index'])->name('study-years');
            Route::get('getData', [StudyYearController::class, 'getData'])->name('study-years.getData');
            Route::post('store', [StudyYearController::class, 'store'])->middleware('can:create-study-years')->name('study-years.store');
            Route::get('{studyYear}/show', [StudyYearController::class, 'show'])->middleware('can:update-study-years')->name('study-years.edit');
            Route::post('{studyYear}/update', [StudyYearController::class, 'update'])->middleware('can:update-study-years')->name('study-years.update');
            Route::delete('{studyYear}/delete', [StudyYearController::class, 'destroy'])->middleware('can:delete-study-years')->name('study-years.delete');
            Route::get('{studyYear}/updateSemester', [StudyYearController::class, 'updateSemester'])->middleware('can:update-study-years')->name('study-years.updateSemester');
            Route::get('{studyYear}/updateStatus', [StudyYearController::class, 'updateStatus'])->middleware('can:update-study-years')->name('study-years.updateStatus');
        });
        // Subjects
        Route::prefix('subjects')->middleware('can:read-subjects')->group(function () {
            Route::get('', [SubjectController::class, 'index'])->name('subjects');
            Route::get('getData', [SubjectController::class, 'getData'])->name('subjects.getData');
            Route::post('store', [SubjectController::class, 'store'])->middleware('can:create-subjects')->name('subjects.store');
            Route::get('{subject}/show', [SubjectController::class, 'show'])->middleware('can:update-subjects')->name('subjects.edit');
            Route::post('{subject}/update', [SubjectController::class, 'update'])->middleware('can:update-subjects')->name('subjects.update');
            Route::delete('{subject}/delete', [SubjectController::class, 'destroy'])->middleware('can:delete-subjects')->name('subjects.delete');
            Route::get('{subject}/updateStatus', [SubjectController::class, 'updateStatus'])->middleware('can:update-subjects')->name('subjects.updateStatus');
        });
        // Student Class
        Route::prefix('student-classes')->middleware('can:read-student-classes')->group(function () {
            Route::get('', [StudentClassController::class, 'index'])->name('student-classes');
            Route::get('getData', [StudentClassController::class, 'getData'])->name('student-classes.getData');
            Route::get('{classGroup}/get-student-class', [StudentClassController::class, 'getStudentClass'])->name('student-classes.getStudentClass');
            Route::post('store', [StudentClassController::class, 'store'])->middleware('can:create-student-classes')->name('student-classes.store');
            Route::get('{classGroup}/show', [StudentClassController::class, 'show'])->middleware('can:update-student-classes')->name('student-classes.edit');
            Route::post('{classGroup}/update', [StudentClassController::class, 'update'])->middleware('can:update-student-classes')->name('student-classes.update');
            Route::delete('{classGroup}/delete', [StudentClassController::class, 'destroy'])->middleware('can:delete-student-classes')->name('student-classes.delete');
            Route::get('{classGroup}/updateStatus', [StudentClassController::class, 'updateStatus'])->middleware('can:update-student-classes')->name('subjects.updateStatus');

            Route::prefix('{classGroup}/students')->group(function () {
                Route::get('', [DetailStudentClassController::class, 'index'])->middleware('can:create-student-classes')->name('student-classes.students');
                Route::get('getData', [DetailStudentClassController::class, 'getData'])->name('student-classes.students.getData');
                Route::get('getStudents', [DetailStudentClassController::class, 'getStudents'])->name('student-classes.students.getStudents');
                Route::delete('{studentClass}/delete', [DetailStudentClassController::class, 'destroy'])->middleware('can:delete-student-classes')->name('student-classes.students.delete');
            });
        });

        //   Teachers
        Route::prefix('teacher')->middleware('can:read-teacher')->group(function () {
            Route::get('', [TeacherController::class, 'index'])->name('teacher');
            Route::get('getData', [TeacherController::class, 'getData'])->name('teacher.getData');
            Route::post('store', [TeacherController::class, 'store'])->middleware('can:create-teacher')->name('teacher.store');
            Route::get('{teacher}/show', [TeacherController::class, 'show'])->middleware('can:update-teacher')->name('teacher.edit');
            Route::get('{teacher}/detail', [TeacherController::class, 'show'])->middleware('can:read-teacher')->name('teacher.detail');
            Route::post('{teacher}/update', [TeacherController::class, 'update'])->middleware('can:update-teacher')->name('teacher.update');
            Route::delete('{teacher}/delete', [TeacherController::class, 'destroy'])->middleware('can:delete-teacher')->name('teacher.delete');
            Route::get('{teacher}/updateStatus', [TeacherController::class, 'updateStatus'])->middleware('can:update-teacher')->name('teacher.updateStatus');
        });
        // Settings
        Route::prefix('settings')->middleware('can:read-settings')->group(function () {
            Route::get('', [SettingController::class, 'index'])->name('settings');
            Route::get('{setting}/edit', [SettingController::class, 'edit'])->middleware('can:update-settings')->name('settings.edit');
            Route::post('{setting}/update', [SettingController::class, 'update'])->middleware('can:update-settings')->name('settings.update');
            Route::get('{setting}/updateStatus', [SettingController::class, 'updateStatus'])->middleware('can:update-settings')->name('settings.updateStatus');
        });
    });

    // Users
    Route::prefix('users')->middleware('can:read-users')->group(function(){
        Route::get('', [UserController::class, 'index'])->name('users');
        Route::get('getData', [UserController::class, 'getData'])->name('users.getData');
        Route::get('create', [UserController::class, 'create'])->name('users.create');
        Route::post('store', [UserController::class, 'store'])->name('users.store');
        Route::get('{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::post('{user}/update', [UserController::class, 'update'])->name('users.update');
        Route::delete('{user}/delete', [UserController::class, 'destroy'])->name('users.delete');
        Route::get('{user}/updateStatus', [UserController::class, 'updateStatus'])->name('users.updateStatus');
        Route::post('multipleDelete', [UserController::class, 'multipleDelete'])->name('users.multipleDelete');
    });

    Route::prefix('teacher')->middleware('auth')->group(function () {
        Route::middleware('teacher')->group(function () {
            Route::prefix('dashboard')->middleware('can:read-dashboard')->group(function () {
                Route::get('', [TeacherDashboardController::class, 'index'])->name('teachers.dashboard');
            });
            Route::get('{course}/class-open', [TeacherDashboardController::class, 'openClass'])->name('teachers.open-class');
        });
        Route::get('{course}', [ClassroomController::class, 'signinClassroom'])->name('classroom.signin');
        Route::get('', [ClassroomController::class, 'signoutClassroom'])->name('classroom.signout');
        Route::prefix('classroom')->middleware('classroom.auth')->group(function () {
            Route::get('{course}/home', [ClassroomController::class, 'index'])->name('classroom.home');
        });
    });

    Route::prefix('student')->middleware('auth')->group(function () {
        Route::prefix('dashboard')->middleware('can:read-dashboard')->group(function () {
            Route::get('', [StudentDashboardController::class, 'index'])->name('students.dashboard');
        });
    });
});

Route::get('/error/fallback', function () {
    return view('errors.fallback');
});

Route::get('maintenance', function () {
    return view('errors.maintenance');
})->name('maintenance');
