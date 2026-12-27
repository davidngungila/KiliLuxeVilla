<?php

use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website
|--------------------------------------------------------------------------
| Served on any host (apex, www, IP, localhost). Route names are public
| API — the Blade views and marketing pages link to them by name.
*/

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

/* SEO — sitemap & robots */
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
