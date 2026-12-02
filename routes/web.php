<?php

use App\Http\Controllers\AnalisisCpoController;
use App\Http\Controllers\AnalisisKernelController;
use App\Http\Controllers\DailyReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KernelLossController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\OilLossController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/', fn () => redirect()->route('dashboard'))->name('home');

    Route::middleware('role:admin_it')->prefix('users')->name('users.')->controller(UserManagementController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::patch('/{user}', 'update')->name('update');
        Route::post('/{user}/reset-password', 'resetPassword')->name('password');
    });

    Route::middleware('role:asisten_lab')->prefix('master')->name('master.')->controller(MasterDataController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/tanks', 'storeTank')->name('tanks.store');
        Route::patch('/tanks/{tank}', 'updateTank')->name('tanks.update');
        Route::post('/standards', 'storeStandard')->name('standards.store');
        Route::patch('/standards/{standard}', 'updateStandard')->name('standards.update');
    });

    Route::get('/reports/daily.csv', [DailyReportController::class, 'exportCsv'])
        ->middleware('role:asisten_lab,viewer')
        ->name('reports.daily.csv');
    Route::get('/reports/daily/print', [DailyReportController::class, 'print'])
        ->middleware('role:asisten_lab,viewer')
        ->name('reports.daily.print');

    Route::middleware('role:analis_lab,asisten_lab,viewer,admin_it')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->middleware('verified')
            ->name('dashboard');

        Route::get('/analisis-cpo', [AnalisisCpoController::class, 'index'])->name('analisis-cpo.index');
        Route::get('/analisis-kernel', [AnalisisKernelController::class, 'index'])->name('analisis-kernel.index');
        Route::get('/oil-losses', [OilLossController::class, 'index'])->name('oil-losses.index');
        Route::get('/kernel-losses', [KernelLossController::class, 'index'])->name('kernel-losses.index');
    });

    Route::middleware('role:analis_lab')->group(function () {
        Route::post('/analisis-cpo', [AnalisisCpoController::class, 'store'])->name('analisis-cpo.store');
        Route::post('/analisis-kernel', [AnalisisKernelController::class, 'store'])->name('analisis-kernel.store');
        Route::post('/oil-losses', [OilLossController::class, 'store'])->name('oil-losses.store');
        Route::post('/kernel-losses', [KernelLossController::class, 'store'])->name('kernel-losses.store');
    });

    Route::middleware('role:analis_lab,asisten_lab')->group(function () {
        Route::get('/analisis-cpo/{id}/edit', [AnalisisCpoController::class, 'edit'])->name('analisis-cpo.edit');
        Route::patch('/analisis-cpo/{id}', [AnalisisCpoController::class, 'update'])->name('analisis-cpo.update');
        Route::get('/analisis-kernel/{id}/edit', [AnalisisKernelController::class, 'edit'])->name('analisis-kernel.edit');
        Route::patch('/analisis-kernel/{id}', [AnalisisKernelController::class, 'update'])->name('analisis-kernel.update');
        Route::get('/oil-losses/{id}/edit', [OilLossController::class, 'edit'])->name('oil-losses.edit');
        Route::patch('/oil-losses/{id}', [OilLossController::class, 'update'])->name('oil-losses.update');
        Route::get('/kernel-losses/{id}/edit', [KernelLossController::class, 'edit'])->name('kernel-losses.edit');
        Route::patch('/kernel-losses/{id}', [KernelLossController::class, 'update'])->name('kernel-losses.update');
    });

    Route::middleware('role:asisten_lab')->group(function () {
        Route::post('/analisis-cpo/{id}/approve', [AnalisisCpoController::class, 'approve'])->name('analisis-cpo.approve');
        Route::post('/analisis-kernel/{id}/approve', [AnalisisKernelController::class, 'approve'])->name('analisis-kernel.approve');
        Route::post('/oil-losses/{id}/approve', [OilLossController::class, 'approve'])->name('oil-losses.approve');
        Route::post('/kernel-losses/{id}/approve', [KernelLossController::class, 'approve'])->name('kernel-losses.approve');
    });
});

require __DIR__.'/auth.php';
