<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KeywordController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/the-villa', [PageController::class, 'villa'])->name('villa');
Route::get('/rooms', [PageController::class, 'rooms'])->name('rooms');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/location', [PageController::class, 'location'])->name('location');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/booking', [PageController::class, 'booking'])->name('booking');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::post('/booking', [EnquiryController::class, 'storeBooking'])->name('booking.store');
Route::post('/contact', [EnquiryController::class, 'storeContact'])->name('contact.store');
Route::post('/newsletter', [EnquiryController::class, 'storeNewsletter'])->name('newsletter.store');

/*
|--------------------------------------------------------------------------
| Admin — SEO & keyword management
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->name('login.store');
    });

    Route::middleware('admin')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('seo', [SeoController::class, 'index'])->name('seo.index');
        Route::get('seo/{pageKey}/edit', [SeoController::class, 'edit'])->name('seo.edit');
        Route::put('seo/{pageKey}', [SeoController::class, 'update'])->name('seo.update');

        Route::get('keywords', [KeywordController::class, 'index'])->name('keywords.index');
        Route::get('keywords/create', [KeywordController::class, 'create'])->name('keywords.create');
        Route::post('keywords', [KeywordController::class, 'store'])->name('keywords.store');
        Route::post('keywords/sync', [KeywordController::class, 'sync'])->name('keywords.sync');
        Route::get('keywords/{keyword}', [KeywordController::class, 'show'])->name('keywords.show');
        Route::get('keywords/{keyword}/edit', [KeywordController::class, 'edit'])->name('keywords.edit');
        Route::put('keywords/{keyword}', [KeywordController::class, 'update'])->name('keywords.update');
        Route::delete('keywords/{keyword}', [KeywordController::class, 'destroy'])->name('keywords.destroy');
    });
});
