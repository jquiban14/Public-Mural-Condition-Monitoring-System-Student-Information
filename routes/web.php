<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MuralInspectionController;
use App\Http\Controllers\ReportController;

// Public login routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.post');
});

// Protected administrator routes
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/reports', [ReportController::class, 'index'])
    ->name('reports.index');

    // PDF Export
    Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])
    ->name('reports.export.pdf');

    // Excel Export
    Route::get('/reports/export/excel', [ReportController::class, 'exportExcel'])
    ->name('reports.export.excel');

    Route::resource('inspections', MuralInspectionController::class);

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    

});

// Redirect homepage
Route::redirect('/', '/login');
