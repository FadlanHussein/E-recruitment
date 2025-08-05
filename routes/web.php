<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/chart-data', [DashboardController::class, 'chartData'])->name('chart.data');
Route::get('/applicant-form', [DashboardController::class, 'form'])->name('applicant.form');
Route::post('/applicants', [DashboardController::class, 'storeApplicant'])->name('applicants.store');
