<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    if (auth()->check()) {
        // If user is authenticated, redirect based on role
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.gudang.index');
        }
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard/Index', [
        'user' => auth()->user()
    ]);
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Report routes
    Route::get('/report', [\App\Http\Controllers\ReportController::class, 'index'])->name('report.index');
    Route::post('/report/reset', [\App\Http\Controllers\ReportController::class, 'reset'])->name('report.reset');
    
    // Tracking routes (User)
    Route::get('/tracking', [\App\Http\Controllers\TrackingController::class, 'index'])->name('user.tracking');
    
    // In Unit and Out Unit routes
    Route::post('/in-unit/scan', [\App\Http\Controllers\InUnitController::class, 'scan'])->name('in-unit.scan');
    Route::post('/in-unit/store', [\App\Http\Controllers\InUnitController::class, 'store'])->name('in-unit.store');
    
    Route::post('/out-unit/scan', [\App\Http\Controllers\OutUnitController::class, 'scan'])->name('out-unit.scan');
    Route::post('/out-unit/store', [\App\Http\Controllers\OutUnitController::class, 'store'])->name('out-unit.store');
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes - Only accessible by admin role
Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
    // Gudang routes
    Route::get('/gudang', [\App\Http\Controllers\Admin\AdminGudangController::class, 'index'])->name('gudang.index');
    Route::post('/gudang', [\App\Http\Controllers\Admin\AdminGudangController::class, 'store'])->name('gudang.store');
    Route::put('/gudang/{id}', [\App\Http\Controllers\Admin\AdminGudangController::class, 'update'])->name('gudang.update');
    Route::delete('/gudang/{id}', [\App\Http\Controllers\Admin\AdminGudangController::class, 'destroy'])->name('gudang.destroy');
    Route::post('/gudang/reset', [\App\Http\Controllers\Admin\AdminGudangController::class, 'reset'])->name('gudang.reset');
    
    // User Management routes
    Route::get('/users', [\App\Http\Controllers\Admin\AdminUserController::class, 'index'])->name('users.index');
    Route::post('/users', [\App\Http\Controllers\Admin\AdminUserController::class, 'store'])->name('users.store');
    Route::put('/users/{id}', [\App\Http\Controllers\Admin\AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [\App\Http\Controllers\Admin\AdminUserController::class, 'destroy'])->name('users.destroy');
    
    // Masuk DC routes
    Route::get('/masuk-dc', [\App\Http\Controllers\Admin\AdminMasukDcController::class, 'index'])->name('masuk-dc.index');
    
    // Tracking routes
    Route::get('/tracking', [\App\Http\Controllers\Admin\AdminTrackingController::class, 'index'])->name('tracking.index');
    Route::get('/tracking/search', [\App\Http\Controllers\Admin\AdminTrackingController::class, 'search'])->name('tracking.search');
});

// Redirect old gudang route to admin panel
Route::get('/gudang', function () {
    return redirect()->route('admin.gudang.index');
})->middleware(['auth']);

require __DIR__.'/auth.php';
