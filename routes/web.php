<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminPasswordController; // ✅ NEW
use App\Http\Controllers\Admin\VisitController as AdminVisitController;
use App\Http\Controllers\Admin\PrisonerController;
use App\Http\Controllers\Admin\VisitorController as AdminVisitorController;
use App\Http\Controllers\Visitor\VisitorAuthController;
use App\Http\Controllers\Visitor\VisitorController;
use App\Http\Controllers\Visitor\VisitorPasswordController; // ✅ NEW
use App\Models\ActivityLog;

/*
|--------------------------------------------------------------------------
| Default Landing Page
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => redirect()->route('visitor.login'));

/*
|--------------------------------------------------------------------------
| ✅ FIX: Default Laravel login fallback (DO NOT REMOVE)
|--------------------------------------------------------------------------
*/
Route::get('/login', fn () => redirect()->route('visitor.login'))->name('login');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    // Guest Admin Routes
    Route::middleware('guest:admin')->group(function () {
        Route::get('login', [AdminController::class, 'showLogin'])->name('login');
        Route::post('login', [AdminController::class, 'login'])->name('login.submit');

        // ✅ FORGOT PASSWORD (ADMIN)
        Route::get('forgot-password', [AdminPasswordController::class, 'showLinkRequestForm'])
            ->name('password.request');

        Route::post('forgot-password', [AdminPasswordController::class, 'sendResetLink'])
            ->name('password.email');

        Route::get('reset-password/{token}', [AdminPasswordController::class, 'showResetForm'])
            ->name('password.reset');

        Route::post('reset-password', [AdminPasswordController::class, 'resetPassword'])
            ->name('password.update');
    });

    // Authenticated Admin Routes
    Route::middleware('auth:admin')->group(function () {

        // Dashboard
        Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // Dashboard Data for Axios (live stats)
        Route::get('dashboard/data', [AdminController::class, 'dashboardData'])->name('dashboard.data');

        // Activity API
        Route::get('dashboard/activity', function () {
            return ActivityLog::with('prisoner')
                ->latest()
                ->take(5)
                ->get()
                ->map(function ($log) {
                    return [
                        'prisoner_name' => $log->prisoner->name ?? 'Unknown',
                        'action' => $log->action,
                        'type' => $log->type ?? 'visit',
                        'created_at' => $log->created_at->toISOString(),
                    ];
                });
        })->name('dashboard.activity');

        // Visitors
        Route::resource('visitors', AdminVisitorController::class);

        // Prisoners
        Route::resource('prisoners', PrisonerController::class);
        Route::patch('prisoners/{prisoner}/release', [PrisonerController::class, 'release'])
            ->name('prisoners.release');

        // Visits
        Route::prefix('visits')->name('visits.')->group(function () {
            Route::get('/', [AdminVisitController::class, 'index'])->name('index');
            Route::get('{visit}', [AdminVisitController::class, 'show'])->name('show');

            Route::post('{visit}/approve', [AdminVisitController::class, 'approve'])->name('approve');
            Route::post('{visit}/reject', [AdminVisitController::class, 'reject'])->name('reject');

            Route::post('{visit}/reschedule/approve', [AdminVisitController::class, 'approveReschedule'])
                ->name('reschedule.approve');

            Route::post('{visit}/reschedule/reject', [AdminVisitController::class, 'rejectReschedule'])
                ->name('reschedule.reject');
        });

        // Logout
        Route::post('logout', [AdminController::class, 'logout'])->name('logout');
    });

    Route::fallback(fn() => redirect()->route('admin.login'));
});

/*
|--------------------------------------------------------------------------
| VISITOR ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('visitor')->name('visitor.')->group(function () {

    Route::middleware('guest:visitor')->group(function () {
        Route::get('login', [VisitorAuthController::class, 'showLogin'])->name('login');
        Route::post('login', [VisitorAuthController::class, 'login'])->name('login.submit');

        Route::get('register', [VisitorAuthController::class, 'showRegister'])->name('register');
        Route::post('register', [VisitorAuthController::class, 'register'])->name('register.submit');

        // ✅ FORGOT PASSWORD (VISITOR) — ADDED ONLY
        Route::get('forgot-password', [VisitorPasswordController::class, 'showLinkRequestForm'])
            ->name('password.request');

        Route::post('forgot-password', [VisitorPasswordController::class, 'sendResetLink'])
            ->name('password.email');

        Route::get('reset-password/{token}', [VisitorPasswordController::class, 'showResetForm'])
            ->name('password.reset');

        Route::post('reset-password', [VisitorPasswordController::class, 'resetPassword'])
            ->name('password.update');
    });

    Route::middleware('auth:visitor')->group(function () {

        Route::get('dashboard', [VisitorController::class, 'dashboard'])->name('dashboard');

        Route::get('visits', [VisitorController::class, 'myVisits'])->name('visits');
        Route::get('visit-history', [VisitorController::class, 'visitHistory'])->name('visitHistory');

        Route::get('book-visit', [VisitorController::class, 'bookVisit'])->name('book.visit');
        Route::post('book-visit', [VisitorController::class, 'storeVisit'])->name('store.visit');

        Route::delete('cancel/{visit}', [VisitorController::class, 'cancelVisit'])->name('cancel.visit');

        Route::patch('reschedule/{visit}', [VisitorController::class, 'rescheduleVisit'])->name('reschedule.visit');

        Route::get('available-slots', [VisitorController::class, 'availableSlots'])->name('available.slots');

        Route::post('logout', [VisitorAuthController::class, 'logout'])->name('logout');
    });

    Route::fallback(fn() => redirect()->route('visitor.login'));
});