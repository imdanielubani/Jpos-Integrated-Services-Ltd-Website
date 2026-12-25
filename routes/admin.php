<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\ApartmentController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BookingEnquiryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\BrandingController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmailLogController;
use App\Http\Controllers\Admin\EmailTemplateController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\LeadController;
use App\Http\Controllers\Admin\LegalPageController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\NavigationController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Controllers\Admin\PropertySubmissionController;
use App\Http\Controllers\Admin\QuoteRequestController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SystemController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\TradeAccountController;
use App\Http\Controllers\Admin\UserController;
use App\Settings\SettingsRegistry;
use Illuminate\Support\Facades\Route;

/*
| Administration dashboard. Registered only when JPOS_ADMIN_PATH is set,
| under that private path. Every route needs a signed in, active, verified
| administrator, and each module checks its own permissions.
*/

Route::get('/', DashboardController::class)->middleware('permission:dashboard.view')->name('dashboard');
Route::get('analytics', AnalyticsController::class)->middleware('permission:analytics.view')->name('analytics');

Route::middleware('permission:leads.view')->prefix('leads')->name('leads.')->group(function (): void {
    Route::get('/', [LeadController::class, 'index'])->name('index');
    Route::get('export', [LeadController::class, 'export'])->middleware('permission:leads.export')->name('export');
    Route::get('{lead}', [LeadController::class, 'show'])->name('show');
    Route::put('{lead}', [LeadController::class, 'update'])->middleware('permission:leads.manage')->name('update');
    Route::post('{lead}/notes', [LeadController::class, 'storeNote'])->middleware('permission:leads.manage')->name('notes.store');
    Route::post('{lead}/assign-me', [LeadController::class, 'assignToMe'])->middleware('permission:leads.manage')->name('assign-me');
    Route::post('{lead}/reply', [LeadController::class, 'reply'])->middleware(['permission:leads.manage', 'throttle:20,1'])->name('reply');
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

Route::get('spirits', [BrandController::class, 'home'])
    ->middleware('permission:spirits.view|spirits.trade|spirits.quotes')->name('spirits.index');

Route::prefix('spirits/brands')->name('brands.')->group(function (): void {
    Route::get('/', [BrandController::class, 'index'])->middleware('permission:spirits.view')->name('index');
    Route::get('{brand}/edit', [BrandController::class, 'edit'])->middleware('permission:spirits.view')->name('edit');
    Route::middleware('permission:spirits.manage')->group(function (): void {
        Route::get('create', [BrandController::class, 'create'])->name('create');
        Route::post('/', [BrandController::class, 'store'])->name('store');
        Route::put('{brand}', [BrandController::class, 'update'])->name('update');
    });
    Route::middleware('permission:spirits.delete')->group(function (): void {
        Route::delete('{brand}', [BrandController::class, 'destroy'])->name('destroy');
        Route::post('{id}/restore', [BrandController::class, 'restore'])->whereNumber('id')->name('restore');
    });
});

Route::middleware('permission:spirits.trade')->prefix('spirits/trade-accounts')->name('trade.')->group(function (): void {
    Route::get('/', [TradeAccountController::class, 'index'])->name('index');
    Route::get('{account}', [TradeAccountController::class, 'show'])->name('show');
    Route::post('{account}/decision', [TradeAccountController::class, 'decide'])->name('decide');
    Route::post('{account}/reopen', [TradeAccountController::class, 'reopen'])->name('reopen');
});

Route::middleware('permission:spirits.quotes')->prefix('spirits/quotes')->name('quotes.')->group(function (): void {
    Route::get('/', [QuoteRequestController::class, 'index'])->name('index');
    Route::get('{quote}', [QuoteRequestController::class, 'show'])->name('show');
    Route::put('{quote}', [QuoteRequestController::class, 'update'])->name('update');
});

Route::get('real-estate', [PropertyController::class, 'home'])
    ->middleware('permission:properties.view|properties.submissions')->name('properties.index');

Route::prefix('real-estate/listings')->name('properties.')->group(function (): void {
    Route::get('/', [PropertyController::class, 'index'])->middleware('permission:properties.view')->name('list');
    Route::get('{property}/edit', [PropertyController::class, 'edit'])->middleware('permission:properties.view')->name('edit');
    Route::middleware('permission:properties.manage')->group(function (): void {
        Route::get('create', [PropertyController::class, 'create'])->name('create');
        Route::post('/', [PropertyController::class, 'store'])->name('store');
        Route::put('{property}', [PropertyController::class, 'update'])->name('update');
    });
    Route::middleware('permission:properties.delete')->group(function (): void {
        Route::delete('{property}', [PropertyController::class, 'destroy'])->name('destroy');
        Route::post('{id}/restore', [PropertyController::class, 'restore'])->whereNumber('id')->name('restore');
    });
});

Route::middleware('permission:properties.submissions')->prefix('real-estate/submissions')->name('submissions.')->group(function (): void {
    Route::get('/', [PropertySubmissionController::class, 'index'])->name('index');
    Route::get('{submission}', [PropertySubmissionController::class, 'show'])->name('show');
    Route::post('{submission}/review', [PropertySubmissionController::class, 'decide'])->name('decide');
    Route::post('{submission}/convert', [PropertySubmissionController::class, 'convert'])->middleware('permission:properties.manage')->name('convert');
});

Route::middleware('permission:faqs.manage')->prefix('content')->group(function (): void {
    Route::post('faqs/order', [FaqController::class, 'reorder'])->name('faqs.reorder');
    Route::resource('faqs', FaqController::class)->except('show');
});

Route::middleware('permission:testimonials.manage')->prefix('content')->group(function (): void {
    Route::post('testimonials/order', [TestimonialController::class, 'reorder'])->name('testimonials.reorder');
    Route::resource('testimonials', TestimonialController::class)->except('show');
});

Route::middleware('permission:insights.manage')->prefix('content')->group(function (): void {
    Route::get('insights/{post}/preview', [PostController::class, 'preview'])->name('posts.preview');
    Route::post('insights/{id}/restore', [PostController::class, 'restore'])->whereNumber('id')->name('posts.restore');
    Route::resource('insights', PostController::class)->except('show')->parameters(['insights' => 'post'])->names('posts');
});

Route::middleware('permission:legal.manage')->prefix('content/legal')->name('legal.')->group(function (): void {
    Route::get('/', [LegalPageController::class, 'index'])->name('index');
    Route::get('{page}', [LegalPageController::class, 'edit'])->name('edit');
    Route::get('{page}/preview', [LegalPageController::class, 'preview'])->name('preview');
    Route::post('{page}/publish', [LegalPageController::class, 'publish'])->name('publish');
    Route::post('{page}/sections', [LegalPageController::class, 'store'])->name('sections.store');
    Route::put('{page}/sections/{section}', [LegalPageController::class, 'update'])->name('sections.update');
    Route::post('{page}/sections/{section}/discard', [LegalPageController::class, 'discard'])->name('sections.discard');
    Route::delete('{page}/sections/{section}', [LegalPageController::class, 'destroy'])->name('sections.destroy');
});

Route::middleware('permission:content.manage')->prefix('content/pages')->name('pages.')->group(function (): void {
    Route::get('/', [PageController::class, 'index'])->name('index');
    Route::post('preview/end', [PageController::class, 'stopPreview'])->name('preview.stop');
    Route::get('{page}', [PageController::class, 'edit'])->name('edit');
    Route::get('{page}/preview', [PageController::class, 'preview'])->name('preview');
    Route::post('{page}/publish', [PageController::class, 'publish'])->name('publish');
    Route::post('{page}/order', [PageController::class, 'reorder'])->name('reorder');
    Route::put('{page}/sections/{section}', [PageController::class, 'update'])->name('update');
    Route::post('{page}/sections/{section}/visibility', [PageController::class, 'toggle'])->name('toggle');
    Route::post('{page}/sections/{section}/discard', [PageController::class, 'discard'])->name('discard');
    Route::post('{page}/sections/{section}/reset', [PageController::class, 'reset'])->name('reset');
});

Route::middleware('permission:content.manage')->prefix('content/navigation')->name('navigation.')->group(function (): void {
    Route::get('/', [NavigationController::class, 'index'])->name('index');
    Route::post('/', [NavigationController::class, 'store'])->name('store');
    Route::put('{item}', [NavigationController::class, 'update'])->name('update');
    Route::delete('{item}', [NavigationController::class, 'destroy'])->name('destroy');
    Route::post('{item}/visibility', [NavigationController::class, 'toggle'])->name('toggle');
    Route::post('{item}/move', [NavigationController::class, 'move'])->name('move');
});

Route::middleware('permission:branding.manage')->prefix('content')->group(function (): void {
    Route::resource('banners', BannerController::class)->except('show');
});

Route::middleware('permission:branding.manage')->prefix('content/branding')->name('branding.')->group(function (): void {
    Route::get('/', [BrandingController::class, 'edit'])->name('edit');
    Route::put('/', [BrandingController::class, 'update'])->name('update');
    Route::post('preview', [BrandingController::class, 'preview'])->name('preview');
    Route::post('publish', [BrandingController::class, 'publish'])->name('publish');
    Route::post('discard', [BrandingController::class, 'discard'])->name('discard');
    Route::post('reset', [BrandingController::class, 'reset'])->name('reset');
    Route::post('restore/{revision}', [BrandingController::class, 'restore'])->name('restore');
});

// Ending a preview only clears a session flag, so it needs no permission.
Route::post('content/branding/preview/end', [BrandingController::class, 'stopPreview'])->name('branding.preview.stop');

// Each settings group checks its own permission (see SettingsRegistry).
Route::prefix('settings')->name('settings.')->group(function (): void {
    // {group} matches registry groups only, so team, roles and the audit log keep their own routes.
    $groups = array_keys(SettingsRegistry::groups());
    Route::get('/', [SettingsController::class, 'index'])->name('index');
    Route::get('{group}', [SettingsController::class, 'edit'])->whereIn('group', $groups)->name('edit');
    Route::put('{group}', [SettingsController::class, 'update'])->whereIn('group', $groups)->name('update');
    Route::post('{group}/restore/{revision}', [SettingsController::class, 'restore'])->whereIn('group', $groups)->name('restore');
});

// Team, roles and backups ask for the password again, so a borrowed or stolen
// session cannot add administrators, widen access or take a copy of the data.
Route::middleware(['permission:users.manage', 'password.confirm'])->prefix('settings/team')->name('users.')->group(function (): void {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::post('/', [UserController::class, 'store'])->middleware('throttle:10,1')->name('store');
    Route::put('{user}', [UserController::class, 'update'])->name('update');
    Route::post('{user}/deactivate', [UserController::class, 'deactivate'])->name('deactivate');
    Route::post('{user}/reactivate', [UserController::class, 'reactivate'])->name('reactivate');
    Route::post('{user}/invitation', [UserController::class, 'resend'])->middleware('throttle:10,1')->name('resend');
});

Route::middleware(['permission:roles.manage', 'password.confirm'])->prefix('settings/roles')->name('roles.')->group(function (): void {
    Route::get('/', [RoleController::class, 'index'])->name('index');
    Route::post('/', [RoleController::class, 'store'])->name('store');
    Route::put('{role}', [RoleController::class, 'update'])->name('update');
    Route::delete('{role}', [RoleController::class, 'destroy'])->name('destroy');
});

Route::middleware('permission:audit.view')->prefix('settings/audit-log')->name('audit.')->group(function (): void {
    Route::get('/', [AuditLogController::class, 'index'])->name('index');
    Route::get('export', [AuditLogController::class, 'export'])->middleware('throttle:10,1')->name('export');
    Route::get('{log}', [AuditLogController::class, 'show'])->whereNumber('log')->name('show');
});

Route::prefix('emails')->name('emails.')->group(function (): void {
    Route::get('/', [EmailTemplateController::class, 'home'])->middleware('permission:emails.manage|emails.logs')->name('index');
    Route::get('log', [EmailLogController::class, 'index'])->middleware('permission:emails.logs')->name('logs');
    Route::post('log/retry', [EmailLogController::class, 'retry'])->middleware('permission:emails.manage')->name('retry');
    Route::middleware('permission:emails.manage')->group(function (): void {
        Route::get('templates', [EmailTemplateController::class, 'index'])->name('templates');
        Route::get('templates/{template}', [EmailTemplateController::class, 'edit'])->name('edit');
        Route::put('templates/{template}', [EmailTemplateController::class, 'update'])->name('update');
        Route::get('templates/{template}/preview', [EmailTemplateController::class, 'preview'])->name('preview');
        Route::post('templates/{template}/test', [EmailTemplateController::class, 'test'])->middleware('throttle:6,1')->name('test');
        Route::post('templates/{template}/restore', [EmailTemplateController::class, 'restore'])->name('restore');
    });
});

// Your own account. Showing two step codes and devices asks for the password again first.
Route::middleware('password.confirm')->prefix('account')->name('account.')->group(function (): void {
    Route::get('/', [AccountController::class, 'edit'])->name('edit');
    Route::put('/', [AccountController::class, 'update'])->name('update');
    Route::post('sign-out-others', [AccountController::class, 'signOutOthers'])->name('sign-out-others');
});

// Everyone reads only their own notifications, so no permission is needed.
Route::prefix('notifications')->name('notifications.')->group(function (): void {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::get('feed', [NotificationController::class, 'feed'])->middleware('throttle:12,1')->name('feed');
    Route::get('latest', [NotificationController::class, 'latest'])->middleware('throttle:30,1')->name('latest');
    Route::put('preferences', [NotificationController::class, 'preferences'])->name('preferences');
    Route::post('read', [NotificationController::class, 'readAll'])->name('read-all');
    Route::post('clear', [NotificationController::class, 'clearRead'])->name('clear');
    Route::get('{id}', [NotificationController::class, 'open'])->whereUuid('id')->name('open');
});

Route::prefix('settings/system')->name('system.')->middleware(['permission:backups.manage', 'password.confirm'])->group(function (): void {
    Route::get('/', [SystemController::class, 'index'])->name('index');
    Route::post('backups', [SystemController::class, 'backup'])->middleware('throttle:3,10')->name('backup');
    Route::get('backups/{name}', [SystemController::class, 'download'])->name('download');
    Route::delete('backups/{name}', [SystemController::class, 'destroy'])->name('destroy');
    Route::post('cache', [SystemController::class, 'clearCache'])->name('clear-cache');
});
