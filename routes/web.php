<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public-facing routes
Route::get('/', function () {
    return view('public.home');
})->name('home');

Route::get('/about-us', function () {
    return view('public.company.about_us');
})->name('company');

Route::get('/testimonials', function () {
    return view('public.testimonial.testimonials');
})->name('testimonial');

Route::get('/blog', function () {
    return view('public.blog.blog');
})->name('blog');

Route::get('/blog/{slug}', function ($slug) {
    return view('public.blog.article');
})->name('article');

Route::get('/contact-us', function () {
    return view('public.enquiry.contact_us');
})->name('contact_us');

Route::get('/careers', function () {
    return view('public.enquiry.careers');
})->name('career');

Route::get('/gallery', function () {
    return view('public.gallery.gallery');
})->name('gallery');

Route::get('/project/{slug}', function ($slug) {
    return view('public.project.project');
})->name('project');

Route::get('/service/{slug}', function ($slug) {
    return view('public.service.service');
})->name('service');

Route::get('/products', function () {
    return view('public.service.products');
})->name('products');

Route::get('/404-page', function () {
    return view('public.404-page');
})->name('404-page');

Route::get('/coming-soon', function () {
    return view('public.coming-soon');
})->name('coming-soon');

Route::get('/privacy-policy', function () {
    return view('public.privacy-policy');
})->name('privacy_policy');

Route::get('/search', function () {
    return view('public.search-results');
})->name('search');

Route::get('/search-results', function () {
    return view('public.search-results');
})->name('search-results');

// Newsletter subscription
Route::post('/subscribe', function () {
    return back()->with('success', 'Subscribed successfully!');
})->name('subscribe');

// Dashboard routes
Route::get('/dashboard', function () {
    if (request()->user()?->is_admin) {
        abort(403);
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::get('/company/settings', function () {
        return view('admin.company.settings');
    })->name('company.settings');
});

require __DIR__.'/auth.php';
