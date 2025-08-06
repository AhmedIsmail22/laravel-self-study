<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
//Excel
use App\Http\Controllers\Api\Excel\{
    UserImportController,
    UserExportController,
    UserTemplateExportController
};
use App\Http\Controllers\Tenant\HomePageController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


//Excel
Route::post('import-users', [UserImportController::class, 'import']);
Route::get('/export-users', [UserExportController::class, 'export']);
Route::post('/download-user-template', [UserTemplateExportController::class, 'export']);
Route::get('/', function(){
    return 'API';
});


Route::middleware(['tenants'])->group(function (){
    Route::get('categories', [HomePageController::class, "index"]);
});