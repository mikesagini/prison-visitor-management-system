<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminAuthController;

/*
|--------------------------------------------------------------------------
| Admin Authentication Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware('guest:admin')->group(function () {
    Route::get('login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
});

/*
|--------------------------------------------------------------------------
| Admin Protected Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth:admin', 'role_or_permission:admin'])->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::get('/visitors', [AdminController::class, 'visitors'])->name('admin.visitors');

    Route::get('/prisoners', [AdminController::class, 'prisoners'])->name('admin.prisoners');

    Route::get('/visits', [AdminController::class, 'visits'])->name('admin.visits');

    Route::get('/visits/manage', [AdminController::class, 'manageVisits'])->name('admin.visits.manage');

    Route::post('/visits/approve/{id}', [AdminController::class, 'approveVisit'])->name('admin.visits.approve');

    Route::post('/visits/reject/{id}', [AdminController::class, 'rejectVisit'])->name('admin.visits.reject');

    Route::post('logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});