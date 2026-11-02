<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public site - Ace Collision Experts
|--------------------------------------------------------------------------
| 22 public routes, matching the Sitemap tab of the content/SEO plan.
| Trailing slashes on /services/ and /about-us/ are intentional: they are the
| URLs the SEO plan targets. Laravel treats '/services/' and '/services' as
| the same route, so both resolve.
*/
Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/services', [PageController::class, 'servicesIndex'])->name('services.index');
Route::get('/services/{service}', [PageController::class, 'service'])->name('services.show');

Route::get('/service-areas', [PageController::class, 'serviceAreas'])->name('service-areas');

Route::get('/about-us', [PageController::class, 'about'])->name('about');

Route::get('/contact-us', [PageController::class, 'contact'])->name('contact');
Route::post('/contact-us', [ContactController::class, 'store'])->name('contact.store');

Route::get('/blogs', [PageController::class, 'blogIndex'])->name('blog.index');
Route::get('/blogs/{post}', [PageController::class, 'blogShow'])->name('blog.show');

Route::get('/faqs', [PageController::class, 'faqs'])->name('faqs');

/*
| The 10 service-area landing pages. Registered from config so there is one
| reusable view rather than 10 near-duplicate templates. Declared last so a
| city slug can never shadow a real page above it.
*/
Route::get('/{area}', [PageController::class, 'area'])
    ->whereIn('area', array_keys(config('ace.areas')))
    ->name('area');

/*
|--------------------------------------------------------------------------
| Authenticated (shared) — profile
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();

        return redirect($user->role === 'admin' ? route('admin.contact.index') : route('home'));
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/admin.php';
require __DIR__.'/auth.php';
