<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/


Route::post('login', [\App\Http\Controllers\Api\AuthController::class, 'login']);
Route::post('register', [\App\Http\Controllers\Api\AuthController::class, 'register']);
Route::post('has-username', [\App\Http\Controllers\Api\AuthController::class, 'isUsername']);

Route::prefix('clinic')->group(function () {
    Route::post('login', [\App\Http\Controllers\Api\AuthController::class, 'clinicLogin']);
    // Super Admin
    Route::middleware(['auth:sanctum', 'clinic.user', 'throttle:1000,1' ])->group(function () {
        Route::get('logout', [\App\Http\Controllers\Api\AuthController::class, 'logout']);

        Route::prefix('user')->group(function () {
            Route::get('/index', [\App\Http\Controllers\Api\ClinicUserController::class, 'index']);
            Route::get('/actives', [\App\Http\Controllers\Api\ClinicUserController::class, 'activeIndex']);
            Route::get('/get/paginate/{count}', [\App\Http\Controllers\Api\ClinicUserController::class, 'getPaginate']);
            Route::get('/orderBy/{column}/{type}', [\App\Http\Controllers\Api\ClinicUserController::class, 'orderBy']);
            Route::get('/show/{id}', [\App\Http\Controllers\Api\ClinicUserController::class, 'show']);
            Route::post('/create', [\App\Http\Controllers\Api\ClinicUserController::class, 'create']);
            Route::post('/update/{id}', [\App\Http\Controllers\Api\ClinicUserController::class, 'update']);
            Route::get('/search/{search}', [\App\Http\Controllers\Api\ClinicUserController::class, 'search']);
            Route::get('/delete/{id}', [\App\Http\Controllers\Api\ClinicUserController::class, 'destroy']);
        });

    });

});

// Super Admin
Route::middleware(['auth:sanctum', 'admin', 'throttle:1000,1' ])->group(function () {
    Route::get('/user', [\App\Http\Controllers\Api\AuthController::class, 'user']);
    Route::get('logout', [\App\Http\Controllers\Api\AuthController::class, 'logout']);

    Route::prefix('user')->group(function () {

        Route::get('/index', [\App\Http\Controllers\Api\UserController::class, 'index']);
        Route::get('/actives', [\App\Http\Controllers\Api\UserController::class, 'activeIndex']);
        Route::get('/paginate/{count}', [\App\Http\Controllers\Api\UserController::class, 'getPaginate']);
        Route::get('/orderBy/{column}/{type}', [\App\Http\Controllers\Api\UserController::class, 'orderBy']);
        Route::get('/show/{id}', [\App\Http\Controllers\Api\UserController::class, 'show']);
        Route::post('/create', [\App\Http\Controllers\Api\UserController::class, 'create']);
        Route::post('/update/{id}', [\App\Http\Controllers\Api\UserController::class, 'update']);
        Route::post('/profil-update/{id}', [\App\Http\Controllers\Api\UserController::class, 'profilUpdate']);
        Route::post('/update-password/{id}', [\App\Http\Controllers\Api\UserController::class, 'changePassword']);
        Route::get('/search/{search}', [\App\Http\Controllers\Api\UserController::class, 'search']);
        Route::get('/delete/{id}', [\App\Http\Controllers\Api\UserController::class, 'destroy']);
        // change password
        Route::post('/changePassword', [\App\Http\Controllers\Api\UserController::class, 'changePassword']);
    });

    Route::prefix('/role')->group(function () {
        Route::get('/index', [\App\Http\Controllers\Api\RoleController::class, 'index']);
        Route::get('/notification/{id}', [\App\Http\Controllers\Api\RoleController::class, 'getNotification']);
        Route::get('/actives', [\App\Http\Controllers\Api\RoleController::class, 'activeIndex']);
        Route::get('/paginate/{count}', [\App\Http\Controllers\Api\RoleController::class, 'getPaginate']);
        Route::get('/orderBy/{column}/{type}', [\App\Http\Controllers\Api\RoleController::class, 'orderBy']);
        Route::get('/show/{id}', [\App\Http\Controllers\Api\RoleController::class, 'show']);
        Route::post('/create', [\App\Http\Controllers\Api\RoleController::class, 'create']);
        Route::post('/update/{id}', [\App\Http\Controllers\Api\RoleController::class, 'update']);
        Route::get('/search/{search}', [\App\Http\Controllers\Api\RoleController::class, 'search']);
        Route::get('/delete/{id}', [\App\Http\Controllers\Api\RoleController::class, 'destroy']);
    });

    Route::prefix('/menu')->group(function () {
        Route::get('/index', [\App\Http\Controllers\Api\MenuController::class, 'index']);
        Route::get('/actives', [\App\Http\Controllers\Api\MenuController::class, 'activeIndex']);
        Route::get('/paginate/{count}', [\App\Http\Controllers\Api\MenuController::class, 'getPaginate']);
        Route::get('/orderBy/{column}/{type}', [\App\Http\Controllers\Api\MenuController::class, 'orderBy']);
        Route::get('/show/{id}', [\App\Http\Controllers\Api\MenuController::class, 'show']);
    });


    Route::prefix('/setting')->group(function () {
        Route::get('/index', [\App\Http\Controllers\Api\SettingController::class, 'index']);
        Route::get('/actives', [\App\Http\Controllers\Api\SettingController::class, 'activeIndex']);
        Route::get('/paginate/{count}', [\App\Http\Controllers\Api\SettingController::class, 'getPaginate']);
        Route::get('/orderBy/{column}/{type}', [\App\Http\Controllers\Api\SettingController::class, 'orderBy']);
        Route::get('/show/{id}', [\App\Http\Controllers\Api\SettingController::class, 'show']);
        Route::post('/create', [\App\Http\Controllers\Api\SettingController::class, 'create']);
        Route::post('/update-currency', [\App\Http\Controllers\Api\SettingController::class, 'updateCurrency']);
        Route::post('/update/{id}', [\App\Http\Controllers\Api\SettingController::class, 'update']);
        Route::get('/search/{search}', [\App\Http\Controllers\Api\SettingController::class, 'search']);
        Route::get('/delete/{id}', [\App\Http\Controllers\Api\SettingController::class, 'destroy']);
    });

 

        
   
Route::prefix('/teacher')->group(function () {
    Route::get('/index', [\App\Http\Controllers\Api\TeacherController::class, 'index']);
    Route::get('/actives', [\App\Http\Controllers\Api\TeacherController::class, 'activeIndex']);
    Route::get('/paginate/{count}', [\App\Http\Controllers\Api\TeacherController::class, 'getPaginate']);
    Route::get('/orderBy/{column}/{type}', [\App\Http\Controllers\Api\TeacherController::class, 'orderBy']);
    Route::get('/show/{id}', [\App\Http\Controllers\Api\TeacherController::class, 'show']);
    Route::post('/create', [\App\Http\Controllers\Api\TeacherController::class, 'create']);
    Route::post('/update/{id}', [\App\Http\Controllers\Api\TeacherController::class, 'update']);
    Route::get('/search/{search}', [\App\Http\Controllers\Api\TeacherController::class, 'search']);
    Route::get('/delete/{id}', [\App\Http\Controllers\Api\TeacherController::class, 'destroy']);
});



Route::prefix('/science')->group(function () {
    Route::get('/index', [\App\Http\Controllers\Api\ScienceController::class, 'index']);
    Route::get('/actives', [\App\Http\Controllers\Api\ScienceController::class, 'activeIndex']);
    Route::get('/paginate/{count}', [\App\Http\Controllers\Api\ScienceController::class, 'getPaginate']);
    Route::get('/orderBy/{column}/{type}', [\App\Http\Controllers\Api\ScienceController::class, 'orderBy']);
    Route::get('/show/{id}', [\App\Http\Controllers\Api\ScienceController::class, 'show']);
    Route::post('/create', [\App\Http\Controllers\Api\ScienceController::class, 'create']);
    Route::post('/update/{id}', [\App\Http\Controllers\Api\ScienceController::class, 'update']);
    Route::get('/search/{search}', [\App\Http\Controllers\Api\ScienceController::class, 'search']);
    Route::get('/delete/{id}', [\App\Http\Controllers\Api\ScienceController::class, 'destroy']);
});



Route::prefix('/group')->group(function () {
    Route::get('/index', [\App\Http\Controllers\Api\GroupController::class, 'index']);
    Route::get('/actives', [\App\Http\Controllers\Api\GroupController::class, 'activeIndex']);
    Route::get('/paginate/{count}', [\App\Http\Controllers\Api\GroupController::class, 'getPaginate']);
    Route::get('/orderBy/{column}/{type}', [\App\Http\Controllers\Api\GroupController::class, 'orderBy']);
    Route::get('/show/{id}', [\App\Http\Controllers\Api\GroupController::class, 'show']);
    Route::post('/create', [\App\Http\Controllers\Api\GroupController::class, 'create']);
    Route::post('/update/{id}', [\App\Http\Controllers\Api\GroupController::class, 'update']);
    Route::get('/search/{search}', [\App\Http\Controllers\Api\GroupController::class, 'search']);
    Route::get('/delete/{id}', [\App\Http\Controllers\Api\GroupController::class, 'destroy']);
});




Route::prefix('/student')->group(function () {
    Route::get('/index', [\App\Http\Controllers\Api\StudentController::class, 'index']);
    Route::get('/actives', [\App\Http\Controllers\Api\StudentController::class, 'activeIndex']);
    Route::get('/paginate/{count}', [\App\Http\Controllers\Api\StudentController::class, 'getPaginate']);
    Route::get('/orderBy/{column}/{type}', [\App\Http\Controllers\Api\StudentController::class, 'orderBy']);
    Route::get('/show/{id}', [\App\Http\Controllers\Api\StudentController::class, 'show']);
    Route::post('/create', [\App\Http\Controllers\Api\StudentController::class, 'create']);
    Route::post('/update/{id}', [\App\Http\Controllers\Api\StudentController::class, 'update']);
    Route::get('/search/{search}', [\App\Http\Controllers\Api\StudentController::class, 'search']);
    Route::get('/delete/{id}', [\App\Http\Controllers\Api\StudentController::class, 'destroy']);
});


Route::prefix('/groupStudent')->group(function () {
    Route::get('/index', [\App\Http\Controllers\Api\GroupStudentController::class, 'index']);
    Route::get('/actives', [\App\Http\Controllers\Api\GroupStudentController::class, 'activeIndex']);
    Route::get('/paginate/{count}', [\App\Http\Controllers\Api\GroupStudentController::class, 'getPaginate']);
    Route::get('/orderBy/{column}/{type}', [\App\Http\Controllers\Api\GroupStudentController::class, 'orderBy']);
    Route::get('/show/{id}', [\App\Http\Controllers\Api\GroupStudentController::class, 'show']);
    Route::post('/create', [\App\Http\Controllers\Api\GroupStudentController::class, 'create']);
    Route::post('/update/{id}', [\App\Http\Controllers\Api\GroupStudentController::class, 'update']);
    Route::get('/search/{search}', [\App\Http\Controllers\Api\GroupStudentController::class, 'search']);
    Route::get('/delete/{id}', [\App\Http\Controllers\Api\GroupStudentController::class, 'destroy']);
});


});

/*
    System administrator is the way to recover the user password.
    !!! Attention this direction should stand in the review just remove the comment to reset the password.
    once you have reset the password, take it back to the comment.  !!!
*/

Route::get('/reset-password', [\App\Http\Controllers\Api\AuthController::class, 'resetPassword']);



