<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\ApartmentController;
use App\Http\Controllers\Admin\BookingEnquiryController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\MediaController;
use Illuminate\Support\Facades\Route;

/*
| Administration dashboard. Registered only when JPOS_ADMIN_PATH is set,
| under that private path. Every route needs a signed in, active, verified
| administrator, and each module checks its own permissions.
*/

Route::get('/', DashboardController::class)->middleware('permission:dashboard.view')->name('dashboard');

Route::middleware('permission:leads.view')->prefix('leads')->name('leads.')->group(function (): void {
    Route::get('/', [LeadController::class, 'index'])->name('index');
    Route::get('export', [LeadController::class, 'export'])->middleware('permission:leads.export')->name('export');
    Route::get('{lead}', [LeadController::class, 'show'])->name('show');
    Route::put('{lead}', [LeadController::class, 'update'])->middleware('permission:leads.manage')->name('update');
    Route::post('{lead}/notes', [LeadController::class, 'storeNote'])->middleware('permission:leads.manage')->name('notes.store');
});

Route::get('content', ContentController::class)->name('content.index');

Route::middleware('permission:media.manage')->group(function (): void {
    Route::resource('media', MediaController::class)->only(['index', 'store', 'edit', 'update', 'destroy'])->parameters(['media' => 'medium']);
});

Route::prefix('apartments')->name('apartments.')->group(function (): void {
    Route::middleware('permission:apartments.view')->group(function (): void {
        Route::get('/', [ApartmentController::class, 'index'])->name('index');
        Route::get('{apartment}/edit', [ApartmentController::class, 'edit'])->name('edit');
    });
    Route::middleware('permission:apartments.manage')->group(function (): void {
        Route::get('create', [ApartmentController::class, 'create'])->name('create');
        Route::post('/', [ApartmentController::class, 'store'])->name('store');
        Route::put('{apartment}', [ApartmentController::class, 'update'])->name('update');
        Route::post('reorder', [ApartmentController::class, 'reorder'])->name('reorder');
    });
    Route::middleware('permission:apartments.delete')->group(function (): void {
        Route::delete('{apartment}', [ApartmentController::class, 'destroy'])->name('destroy');
        Route::post('{id}/restore', [ApartmentController::class, 'restore'])->whereNumber('id')->name('restore');
    });
    Route::middleware('permission:apartments.availability')->group(function (): void {
        Route::post('{apartment}/blocked-dates', [ApartmentController::class, 'block'])->name('block');
        Route::delete('{apartment}/blocked-dates/{range}', [ApartmentController::class, 'unblock'])->whereNumber('range')->name('unblock');
    });
});

Route::middleware('permission:apartments.bookings')->prefix('booking-enquiries')->name('bookings.')->group(function (): void {
    Route::get('/', [BookingEnquiryController::class, 'index'])->name('index');
    Route::get('export', [BookingEnquiryController::class, 'export'])->middleware('permission:leads.export')->name('export');
    Route::get('{booking}', [BookingEnquiryController::class, 'show'])->name('show');
    Route::put('{booking}', [BookingEnquiryController::class, 'update'])->name('update');
});
