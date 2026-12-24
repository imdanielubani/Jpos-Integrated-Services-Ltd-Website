<?php

use App\Http\Controllers\ApartmentBookingController;
use App\Http\Controllers\ApartmentController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RealEstateController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SpiritsController;
use App\Http\Controllers\SpiritsTradeController;
use App\Http\Middleware\EnsureAgeVerified;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

/*
| Serviced apartments
*/
Route::prefix('apartments')->name('apartments.')->group(function (): void {
    Route::get('/', [ApartmentController::class, 'index'])->name('index');
    Route::get('{slug}', [ApartmentController::class, 'show'])->name('show');

    Route::get('{slug}/book', [ApartmentBookingController::class, 'create'])->name('book');
    Route::get('{slug}/book/review', [ApartmentBookingController::class, 'review'])->name('book.review');
    Route::post('{slug}/book', [ApartmentBookingController::class, 'store'])
        ->middleware('throttle:forms')->name('book.store');
    Route::get('{slug}/book/status', [ApartmentBookingController::class, 'status'])->name('book.status');
});

/*
| Premium spirits (B2B, age verified)
*/
Route::prefix('spirits')->name('spirits.')->group(function (): void {
    Route::get('age-check', [SpiritsController::class, 'ageCheck'])->name('age');
    Route::post('age-check', [SpiritsController::class, 'confirmAge'])
        ->middleware('throttle:forms')->name('age.confirm');

    Route::middleware(EnsureAgeVerified::class)->group(function (): void {
        Route::get('/', [SpiritsController::class, 'index'])->name('index');
        Route::get('brands', [SpiritsController::class, 'catalogue'])->name('brands');
        Route::get('brands/{slug}', [SpiritsController::class, 'brand'])->name('brand');

        Route::get('quote', [SpiritsTradeController::class, 'quote'])->name('quote');
        Route::post('quote', [SpiritsTradeController::class, 'storeQuote'])
            ->middleware('throttle:forms')->name('quote.store');
        Route::get('distributor', [SpiritsTradeController::class, 'distributor'])->name('distributor');
        Route::post('distributor', [SpiritsTradeController::class, 'storeDistributor'])
            ->middleware('throttle:forms')->name('distributor.store');
        Route::get('trade-account', [SpiritsTradeController::class, 'tradeAccount'])->name('trade');
        Route::post('trade-account', [SpiritsTradeController::class, 'storeTradeAccount'])
            ->middleware('throttle:forms')->name('trade.store');
    });
});

/*
| Real estate
*/
Route::permanentRedirect('realestate', '/real-estate');

Route::prefix('real-estate')->name('real-estate.')->group(function (): void {
    Route::get('/', [RealEstateController::class, 'index'])->name('index');
    Route::get('listings', [RealEstateController::class, 'listings'])->name('listings');
    Route::get('list-your-property', [RealEstateController::class, 'listProperty'])->name('list');
    Route::post('list-your-property', [RealEstateController::class, 'storeListing'])
        ->middleware('throttle:forms')->name('list.store');
    Route::get('{slug}', [RealEstateController::class, 'show'])->name('show');
    Route::post('{slug}/enquire', [RealEstateController::class, 'enquire'])
        ->middleware('throttle:forms')->name('enquire');
});

/*
| Company and editorial
*/
Route::get('about', [PageController::class, 'about'])->name('about');
Route::get('contact', [ContactController::class, 'show'])->name('contact');
Route::post('contact', [ContactController::class, 'store'])->middleware('throttle:forms')->name('contact.store');
Route::get('faq', [PageController::class, 'faq'])->name('faq');
Route::get('privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('terms', [PageController::class, 'terms'])->name('terms');

Route::get('insights', [BlogController::class, 'index'])->name('blog.index');
Route::get('insights/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::permanentRedirect('journal', '/insights');
Route::get('journal/{slug}', fn (string $slug) => redirect()->route('blog.show', $slug, 301));

Route::get('sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('robots.txt', [SitemapController::class, 'robots'])->name('robots');
