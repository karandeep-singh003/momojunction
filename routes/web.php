<?php

use App\Http\Controllers\EnquiryController;
use Illuminate\Support\Facades\Route;

// The restaurant pages do not need a database connection to display.
Route::view('/', 'home')->name('home');
Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/privacy', 'privacy')->name('privacy');

// Allow only a few form submissions per minute from one address.
Route::post('/enquiries', [EnquiryController::class, 'store'])
    ->middleware('throttle:10,1')->name('enquiries.store');

// Let search engines discover the public pages.
Route::get('/sitemap.xml', function () {
    return response()->view('sitemap')->header('Content-Type', 'application/xml');
});