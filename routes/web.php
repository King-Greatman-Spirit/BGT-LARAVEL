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
        return redirect()->route('admin.dashboard');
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
    Route::get('/dashboard', function () { return view('admin.dashboard'); })->name('dashboard');

    // Company
    Route::get('/company/settings', function () { return view('admin.company.settings'); })->name('company.settings');
    Route::get('/company/awards', [\App\Http\Controllers\Admin\Company\AwardController::class, 'index'])->name('company.awards.index');
    Route::get('/company/awards/create', [\App\Http\Controllers\Admin\Company\AwardController::class, 'create'])->name('company.awards.create');
    Route::post('/company/awards', [\App\Http\Controllers\Admin\Company\AwardController::class, 'store'])->name('company.awards.store');
    Route::get('/company/awards/{award}/edit', [\App\Http\Controllers\Admin\Company\AwardController::class, 'edit'])->name('company.awards.edit');
    Route::put('/company/awards/{award}', [\App\Http\Controllers\Admin\Company\AwardController::class, 'update'])->name('company.awards.update');
    Route::delete('/company/awards/{award}', [\App\Http\Controllers\Admin\Company\AwardController::class, 'destroy'])->name('company.awards.destroy');
    Route::get('/company/recognitions', [\App\Http\Controllers\Admin\Company\RecognitionController::class, 'index'])->name('company.recognitions.index');
    Route::get('/company/recognitions/create', [\App\Http\Controllers\Admin\Company\RecognitionController::class, 'create'])->name('company.recognitions.create');
    Route::post('/company/recognitions', [\App\Http\Controllers\Admin\Company\RecognitionController::class, 'store'])->name('company.recognitions.store');
    Route::get('/company/recognitions/{recognition}/edit', [\App\Http\Controllers\Admin\Company\RecognitionController::class, 'edit'])->name('company.recognitions.edit');
    Route::put('/company/recognitions/{recognition}', [\App\Http\Controllers\Admin\Company\RecognitionController::class, 'update'])->name('company.recognitions.update');
    Route::delete('/company/recognitions/{recognition}', [\App\Http\Controllers\Admin\Company\RecognitionController::class, 'destroy'])->name('company.recognitions.destroy');

    // Projects
    Route::get('/projects', function () { return view('admin.projects.index'); })->name('projects.index');
    Route::get('/projects/create', function () { return view('admin.projects.create'); })->name('projects.create');
    Route::get('/projects/{project}/edit', function () { return view('admin.projects.edit'); })->name('projects.edit');
    Route::get('/projects/clients', function () { return view('admin.projects.clients.index'); })->name('projects.clients.index');
    Route::get('/projects/clients/create', function () { return view('admin.projects.clients.create'); })->name('projects.clients.create');
    Route::get('/projects/clients/{client}/edit', function () { return view('admin.projects.clients.edit'); })->name('projects.clients.edit');
    Route::get('/projects/partners', function () { return view('admin.projects.partners.index'); })->name('projects.partners.index');
    Route::get('/projects/partners/create', function () { return view('admin.projects.partners.create'); })->name('projects.partners.create');
    Route::get('/projects/partners/{partner}/edit', function () { return view('admin.projects.partners.edit'); })->name('projects.partners.edit');
    Route::get('/projects/testimonials', function () { return view('admin.projects.testimonials.index'); })->name('projects.testimonials.index');
    Route::get('/projects/testimonials/create', function () { return view('admin.projects.testimonials.create'); })->name('projects.testimonials.create');
    Route::get('/projects/testimonials/{testimonial}/edit', function () { return view('admin.projects.testimonials.edit'); })->name('projects.testimonials.edit');

    // Services
    Route::get('/services', function () { return view('admin.services.index'); })->name('services.index');
    Route::get('/services/create', function () { return view('admin.services.create'); })->name('services.create');
    Route::get('/services/{service}/edit', function () { return view('admin.services.edit'); })->name('services.edit');

    // CMS
    Route::get('/cms/authors', function () { return view('admin.cms.authors.index'); })->name('cms.authors.index');
    Route::get('/cms/authors/create', function () { return view('admin.cms.authors.create'); })->name('cms.authors.create');
    Route::get('/cms/authors/{author}/edit', function () { return view('admin.cms.authors.edit'); })->name('cms.authors.edit');
    Route::get('/cms/blog', function () { return view('admin.cms.blog.index'); })->name('cms.blog.index');
    Route::get('/cms/blog/create', function () { return view('admin.cms.blog.create'); })->name('cms.blog.create');
    Route::get('/cms/blog/{post}/edit', function () { return view('admin.cms.blog.edit'); })->name('cms.blog.edit');

    // Gallery
    Route::get('/gallery', function () { return view('admin.gallery.index'); })->name('gallery.index');
    Route::get('/gallery/create', function () { return view('admin.gallery.create'); })->name('gallery.create');
    Route::get('/gallery/{image}/edit', function () { return view('admin.gallery.edit'); })->name('gallery.edit');

    // FAQ
    Route::get('/faq', function () { return view('admin.faq.index'); })->name('faq.index');

    // Leads
    Route::get('/leads', function () { return view('admin.leads.index'); })->name('leads.index');
    Route::get('/leads/{lead}', function () { return view('admin.leads.show'); })->name('leads.show');

    // HR
    Route::get('/hr/staff', function () { return view('admin.hr.staff.index'); })->name('hr.staff.index');
    Route::get('/hr/staff/create', function () { return view('admin.hr.staff.create'); })->name('hr.staff.create');
    Route::get('/hr/staff/{staff}/edit', function () { return view('admin.hr.staff.edit'); })->name('hr.staff.edit');
    Route::get('/hr/managers', function () { return view('admin.hr.managers.index'); })->name('hr.managers.index');
    Route::get('/hr/managers/create', function () { return view('admin.hr.managers.create'); })->name('hr.managers.create');
    Route::get('/hr/managers/{manager}/edit', function () { return view('admin.hr.managers.edit'); })->name('hr.managers.edit');

    // Users
    Route::get('/users', function () { return view('admin.users.index'); })->name('users.index');
    Route::get('/users/create', function () { return view('admin.users.create'); })->name('users.create');
    Route::get('/users/{user}/edit', function () { return view('admin.users.edit'); })->name('users.edit');
});

require __DIR__.'/auth.php';
