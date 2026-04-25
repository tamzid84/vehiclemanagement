<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::redirect('/login', '/admin/login')->name('login');

use App\Http\Controllers\ReportController;

Route::get('/vehicle-report/{id}', [ReportController::class, 'show']);
Route::get('/vehicle-report/{id}/pdf', [ReportController::class, 'downloadPdf'])
    ->name('vehicle.report.pdf');
