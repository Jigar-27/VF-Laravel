<?php

use App\Http\Controllers\Varsha\AuthController;
use App\Http\Controllers\Varsha\DashboardController;
use App\Http\Controllers\Varsha\ModuleController;
use App\Http\Controllers\Varsha\SearchController;
use App\Http\Controllers\Varsha\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::pattern('module', 'employee|customer|partner|supplier');

Route::get('/', function () {
    return redirect()->route('varsha.login');
});

Route::prefix('varsha')->name('varsha.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware('varsha.auth')->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/search', [SearchController::class, 'search'])->name('search');

        Route::get('/users/create', [UserManagementController::class, 'create'])
            ->middleware('varsha.role:1,6')
            ->name('users.create');
        Route::post('/users', [UserManagementController::class, 'store'])
            ->middleware('varsha.role:1,6')
            ->name('users.store');

        Route::get('/{module}/users', [ModuleController::class, 'users'])->name('modules.users');
        Route::delete('/{module}/users/{userId}', [ModuleController::class, 'deleteUser'])
            ->middleware('varsha.role:1,6')
            ->name('modules.users.delete');
        Route::put('/{module}/users/{userId}/password', [ModuleController::class, 'updatePassword'])
            ->middleware('varsha.role:1,6')
            ->name('modules.users.password');

        Route::get('/{module}/users/{userId}/records', [ModuleController::class, 'records'])->name('modules.records');
        Route::post('/{module}/users/{userId}/records', [ModuleController::class, 'storeRecord'])->name('modules.records.store');
        Route::put('/{module}/users/{userId}/records/{recordId}', [ModuleController::class, 'updateRecord'])
            ->middleware('varsha.role:1,6')
            ->name('modules.records.update');
        Route::delete('/{module}/users/{userId}/records/{recordId}', [ModuleController::class, 'deleteRecord'])
            ->middleware('varsha.role:1,6')
            ->name('modules.records.delete');

        Route::post('/{module}/users/{userId}/records/bulk-update', [ModuleController::class, 'bulkUpdateStatus'])
            ->middleware('varsha.role:1,6')
            ->name('modules.records.bulkUpdate');

        Route::delete('/{module}/users/{userId}/records/{recordId}/images/{imageId}', [ModuleController::class, 'deleteImage'])
            ->middleware('varsha.role:1,6')
            ->name('modules.records.images.delete');

        Route::get('/{module}/users/{userId}/records/{recordId}/images/{imageId}/serve', [ModuleController::class, 'serveImage'])
            ->name('modules.records.images.serve');

        Route::get('/{module}/users/{userId}/records/export', [ModuleController::class, 'exportCsv'])
            ->name('modules.records.export');

        Route::get('/{module}/users/{userId}/records/print', [ModuleController::class, 'printRecords'])
            ->name('modules.records.print');

        Route::get('/{module}/users/{userId}/records/{recordId}/pdf', [ModuleController::class, 'downloadReceipt'])
            ->name('modules.records.pdf');
    });
});
