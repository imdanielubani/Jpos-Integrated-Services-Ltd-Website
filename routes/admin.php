<?php

declare(strict_types=1);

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
