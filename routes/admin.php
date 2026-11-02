<?php

use App\Http\Controllers\Admin\ContactMessageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin (staff-only) — website contact form submissions
|--------------------------------------------------------------------------
| Everything else that used to live under /admin (vehicles, dealers,
| makes/categories, inquiries, financing apps, testimonials, settings) was
| Tampa Auto Broker back-office functionality and has been removed - Ace
| Collision Experts is a marketing site, not a dealer marketplace. This is
| the one thing staff actually need: a way to read messages submitted
| through the site's contact form without going into the database.
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('contact-messages', [ContactMessageController::class, 'index'])->name('contact.index');
        Route::get('contact-messages/{message}', [ContactMessageController::class, 'show'])->name('contact.show');
    });
