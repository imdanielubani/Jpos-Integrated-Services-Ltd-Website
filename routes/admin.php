<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

/*
| Administration dashboard. Registered only when JPOS_ADMIN_PATH is set,
| under that private path. Every route needs a signed in, active, verified
| administrator, and each module checks its own permissions.
*/

Route::get('/', DashboardController::class)->middleware('permission:dashboard.view')->name('dashboard');
