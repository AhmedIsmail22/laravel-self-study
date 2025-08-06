<?php

use Illuminate\Support\Facades\Route;

//Excel
use App\Http\Controllers\Api\Excel\{
    UserImportController,
    UserExportController,
    UserTemplateExportController
};

Route::middleware(['tenants'])->group(function(){
    Route::get('/', function () {
        return view('welcome');
    });

});



//Excel
Route::post('/import-users', [UserImportController::class, 'import']);
Route::post('/export-users', [UserExportController::class, 'export']);
Route::post('/download-user-template', [UserTemplateExportController::class, 'export']);
