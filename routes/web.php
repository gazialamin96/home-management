<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SuperAdmin\SuperAdminController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\PropertyOwner\PropertyOwnerController;
use App\Http\Controllers\FlatOwner\FlatOwnerController;
use App\Http\Controllers\Tenant\TenantController;

// (You can keep the welcome or redirect to login based on your app flow)
Route::get('/', function () {
    return view('welcome');
});

// Optional: If you want /dashboard to redirect the logged-in user to their role dashboard
// Route::get('/dashboard', function () {
//     return redirect()->route(auth()->user()->role . '.dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// ==========================
// Super Admin Dashboard
// ==========================
Route::middleware(['auth', 'role:super_admin'])->group(function () {
    Route::get('/super_admin/dashboard', [SuperAdminController::class, 'index'])
        ->name('super_admin.dashboard');
});

// ==========================
// Admin Dashboard
// ==========================
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])
        ->name('admin.dashboard');
});

// ==========================
// Property Owner Area
// ==========================
// All URLs start with /property_owner/* (underscore) to match your current pattern.
// All route names start with property_owner.* to match your Blade include usage.
// ==========================
// Property Owner Area
// ==========================
Route::middleware(['auth', 'role:property_owner'])
    ->prefix('property_owner')
    ->as('property_owner.')
    ->group(function () {
        // Dashboard -> use dashboard() (not the properties index)
        Route::get('/dashboard', [\App\Http\Controllers\PropertyOwner\PropertyOwnerController::class, 'dashboard'])
            ->name('dashboard');

        // Properties -> still handled by PropertyOwnerController (your existing methods)
        Route::controller(\App\Http\Controllers\PropertyOwner\PropertyOwnerController::class)
            ->prefix('properties')
            ->as('property.')
            ->group(function () {
                Route::get('/create', 'create')->name('create'); // property_owner.property.create
                Route::post('/', 'store')->name('store');         // property_owner.property.store
                Route::get('/', 'index')->name('index');          // property_owner.property.index
            });

        // The rest (you already have these controllers created)
        Route::get('/bookings', [\App\Http\Controllers\PropertyOwner\BookingController::class, 'index'])
            ->name('booking.index');

        Route::get('/tenants', [\App\Http\Controllers\PropertyOwner\TenantController::class, 'index'])
            ->name('tenant.index');

        Route::get('/payments', [\App\Http\Controllers\PropertyOwner\PaymentController::class, 'index'])
            ->name('payment.index');

        Route::get('/maintenance-requests', [\App\Http\Controllers\PropertyOwner\MaintenanceController::class, 'index'])
            ->name('maintenance.index');

        Route::get('/messages', [\App\Http\Controllers\PropertyOwner\MessageController::class, 'index'])
            ->name('message.index');

        Route::get('/reports', [\App\Http\Controllers\PropertyOwner\ReportController::class, 'index'])
            ->name('report.index');

        Route::get('/profile', [\App\Http\Controllers\PropertyOwner\ProfileController::class, 'index'])
            ->name('profile.index');
    });

    

// ==========================
// Flat Owner Dashboard
// ==========================
Route::middleware(['auth', 'role:flat_owner'])->group(function () {
    Route::get('/flat-owner/dashboard', [FlatOwnerController::class, 'index'])
        ->name('flat_owner.dashboard');
});

// ==========================
// Tenant Dashboard
// ==========================
Route::middleware(['auth', 'role:tenant'])->group(function () {
    Route::get('/tenant/dashboard', [TenantController::class, 'index'])
        ->name('tenant.dashboard');
});

// ==========================
// Profile (generic)
// ==========================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==========================
// Auth Routes (login, register, logout, etc.)
// The POST /logout route('logout') comes from here.
// ==========================
require __DIR__ . '/auth.php';