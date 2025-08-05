<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserImportController;
use App\Http\Controllers\UserExportController;
use App\Http\Controllers\UserTemplateExportController;

Route::get('/', function () {
    return view('welcome');
});



Route::get('/import-users', [UserImportController::class, 'showImportForm']);
Route::post('/import-users', [UserImportController::class, 'import']);
// Route::get('/export-users', [UserExportController::class, 'showExportForm']);
Route::get('/export-users', [UserExportController::class, 'export']);
Route::get('/download-user-template', [UserTemplateExportController::class, 'export']);
