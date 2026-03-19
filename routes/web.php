<?php

use App\Http\Controllers\dashboard\DashboardController;
use App\Http\Controllers\DoctorsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard.app');

Route::resource('/doctor', controller: DoctorsController::class);
