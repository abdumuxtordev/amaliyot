
Route::prefix('/GroupStudent')->GroupStudent(function () {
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
