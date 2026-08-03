<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\PageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\User\UserController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\Admin\LeadController as AdminLeadController;
use Illuminate\Support\Facades\Storage;


// Public-facing routes
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about-us', [PageController::class, 'aboutUs'])->name('company');
Route::get('/testimonials', [PageController::class, 'testimonials'])->name('testimonial');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [PageController::class, 'article'])->name('article');
Route::get('/case-studies', [PageController::class, 'caseStudies'])->name('case-studies');
Route::get('/case-studies/{slug}', [PageController::class, 'caseStudy'])->name('case-study');
Route::get('/contact-us', [PageController::class, 'contactUs'])->name('contact_us');
Route::post('/contact-us', [PageController::class, 'storeLead'])->middleware('throttle:contact-us')->name('contact-us.store');
Route::get('/careers', [PageController::class, 'careers'])->name('career');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/award/{award}', [PageController::class, 'awardShow'])->name('award.show');
Route::get('/project/{slug}', [PageController::class, 'project'])->name('project');
Route::get('/service/{slug}', [PageController::class, 'service'])->name('service');
Route::get('/products', [PageController::class, 'products'])->name('products');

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
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // Company
    Route::get('/company/settings', [\App\Http\Controllers\Admin\Company\CompanySettingsController::class, 'edit'])->name('company.settings');
    Route::post('/company/settings', [\App\Http\Controllers\Admin\Company\CompanySettingsController::class, 'updateDetails'])->name('company.settings.update');
    Route::post('/company/settings/profiles', [\App\Http\Controllers\Admin\Company\CompanySettingsController::class, 'updateProfiles'])->name('company.settings.profiles');
    Route::post('/company/settings/locations', [\App\Http\Controllers\Admin\Company\CompanySettingsController::class, 'updateLocations'])->name('company.settings.locations');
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
    Route::get('/projects', [\App\Http\Controllers\Admin\Project\ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/create', [\App\Http\Controllers\Admin\Project\ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [\App\Http\Controllers\Admin\Project\ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}/edit', [\App\Http\Controllers\Admin\Project\ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/projects/{project}', [\App\Http\Controllers\Admin\Project\ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}', [\App\Http\Controllers\Admin\Project\ProjectController::class, 'destroy'])->name('projects.destroy');
    Route::delete('/projects/images/{image}', [\App\Http\Controllers\Admin\Project\ProjectController::class, 'destroyImage'])->name('projects.images.destroy');
    Route::get('/projects/clients', [\App\Http\Controllers\Admin\Project\ClientController::class, 'index'])->name('projects.clients.index');
    Route::get('/projects/clients/create', [\App\Http\Controllers\Admin\Project\ClientController::class, 'create'])->name('projects.clients.create');
    Route::post('/projects/clients', [\App\Http\Controllers\Admin\Project\ClientController::class, 'store'])->name('projects.clients.store');
    Route::get('/projects/clients/{client}/edit', [\App\Http\Controllers\Admin\Project\ClientController::class, 'edit'])->name('projects.clients.edit');
    Route::put('/projects/clients/{client}', [\App\Http\Controllers\Admin\Project\ClientController::class, 'update'])->name('projects.clients.update');
    Route::delete('/projects/clients/{client}', [\App\Http\Controllers\Admin\Project\ClientController::class, 'destroy'])->name('projects.clients.destroy');
    Route::get('/projects/partners', [\App\Http\Controllers\Admin\Project\PartnerController::class, 'index'])->name('projects.partners.index');
    Route::get('/projects/partners/create', [\App\Http\Controllers\Admin\Project\PartnerController::class, 'create'])->name('projects.partners.create');
    Route::post('/projects/partners', [\App\Http\Controllers\Admin\Project\PartnerController::class, 'store'])->name('projects.partners.store');
    Route::get('/projects/partners/{partner}/edit', [\App\Http\Controllers\Admin\Project\PartnerController::class, 'edit'])->name('projects.partners.edit');
    Route::put('/projects/partners/{partner}', [\App\Http\Controllers\Admin\Project\PartnerController::class, 'update'])->name('projects.partners.update');
    Route::delete('/projects/partners/{partner}', [\App\Http\Controllers\Admin\Project\PartnerController::class, 'destroy'])->name('projects.partners.destroy');
    Route::get('/projects/testimonials', [\App\Http\Controllers\Admin\Project\TestimonialController::class, 'index'])->name('projects.testimonials.index');
    Route::get('/projects/testimonials/create', [\App\Http\Controllers\Admin\Project\TestimonialController::class, 'create'])->name('projects.testimonials.create');
    Route::post('/projects/testimonials', [\App\Http\Controllers\Admin\Project\TestimonialController::class, 'store'])->name('projects.testimonials.store');
    Route::get('/projects/testimonials/{testimonial}/edit', [\App\Http\Controllers\Admin\Project\TestimonialController::class, 'edit'])->name('projects.testimonials.edit');
    Route::put('/projects/testimonials/{testimonial}', [\App\Http\Controllers\Admin\Project\TestimonialController::class, 'update'])->name('projects.testimonials.update');
    Route::delete('/projects/testimonials/{testimonial}', [\App\Http\Controllers\Admin\Project\TestimonialController::class, 'destroy'])->name('projects.testimonials.destroy');

    // Services
    Route::get('/services', [\App\Http\Controllers\Admin\Service\ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/create', [\App\Http\Controllers\Admin\Service\ServiceController::class, 'create'])->name('services.create');
    Route::post('/services', [\App\Http\Controllers\Admin\Service\ServiceController::class, 'store'])->name('services.store');
    Route::get('/services/{service}/edit', [\App\Http\Controllers\Admin\Service\ServiceController::class, 'edit'])->name('services.edit');
    Route::put('/services/{service}', [\App\Http\Controllers\Admin\Service\ServiceController::class, 'update'])->name('services.update');
    Route::delete('/services/{service}', [\App\Http\Controllers\Admin\Service\ServiceController::class, 'destroy'])->name('services.destroy');

    // CMS
    Route::get('/cms/authors', [\App\Http\Controllers\Admin\Cms\AuthorController::class, 'index'])->name('cms.authors.index');
    Route::get('/cms/authors/create', [\App\Http\Controllers\Admin\Cms\AuthorController::class, 'create'])->name('cms.authors.create');
    Route::post('/cms/authors', [\App\Http\Controllers\Admin\Cms\AuthorController::class, 'store'])->name('cms.authors.store');
    Route::get('/cms/authors/{author}/edit', [\App\Http\Controllers\Admin\Cms\AuthorController::class, 'edit'])->name('cms.authors.edit');
    Route::put('/cms/authors/{author}', [\App\Http\Controllers\Admin\Cms\AuthorController::class, 'update'])->name('cms.authors.update');
    Route::delete('/cms/authors/{author}', [\App\Http\Controllers\Admin\Cms\AuthorController::class, 'destroy'])->name('cms.authors.destroy');
    Route::get('/cms/blog', [\App\Http\Controllers\Admin\Cms\ArticleController::class, 'index'])->name('cms.blog.index');
    Route::get('/cms/blog/create', [\App\Http\Controllers\Admin\Cms\ArticleController::class, 'create'])->name('cms.blog.create');
    Route::post('/cms/blog', [\App\Http\Controllers\Admin\Cms\ArticleController::class, 'store'])->name('cms.blog.store');
    Route::get('/cms/blog/{post}/edit', [\App\Http\Controllers\Admin\Cms\ArticleController::class, 'edit'])->name('cms.blog.edit');
    Route::put('/cms/blog/{post}', [\App\Http\Controllers\Admin\Cms\ArticleController::class, 'update'])->name('cms.blog.update');
    Route::delete('/cms/blog/{post}', [\App\Http\Controllers\Admin\Cms\ArticleController::class, 'destroy'])->name('cms.blog.destroy');
    Route::get('/cms/case-studies', [\App\Http\Controllers\Admin\Cms\CaseStudyController::class, 'index'])->name('cms.case-studies.index');
    Route::get('/cms/case-studies/create', [\App\Http\Controllers\Admin\Cms\CaseStudyController::class, 'create'])->name('cms.case-studies.create');
    Route::post('/cms/case-studies', [\App\Http\Controllers\Admin\Cms\CaseStudyController::class, 'store'])->name('cms.case-studies.store');
    Route::get('/cms/case-studies/{caseStudy}/edit', [\App\Http\Controllers\Admin\Cms\CaseStudyController::class, 'edit'])->name('cms.case-studies.edit');
    Route::put('/cms/case-studies/{caseStudy}', [\App\Http\Controllers\Admin\Cms\CaseStudyController::class, 'update'])->name('cms.case-studies.update');
    Route::delete('/cms/case-studies/{caseStudy}', [\App\Http\Controllers\Admin\Cms\CaseStudyController::class, 'destroy'])->name('cms.case-studies.destroy');

    // Gallery
    Route::get('/gallery', [\App\Http\Controllers\Admin\Gallery\GalleryController::class, 'index'])->name('gallery.index');
    Route::get('/gallery/create', [\App\Http\Controllers\Admin\Gallery\GalleryController::class, 'create'])->name('gallery.create');
    Route::post('/gallery', [\App\Http\Controllers\Admin\Gallery\GalleryController::class, 'store'])->name('gallery.store');
    Route::get('/gallery/{gallery_item}/edit', [\App\Http\Controllers\Admin\Gallery\GalleryController::class, 'edit'])->name('gallery.edit');
    Route::put('/gallery/{gallery_item}', [\App\Http\Controllers\Admin\Gallery\GalleryController::class, 'update'])->name('gallery.update');
    Route::delete('/gallery/{gallery_item}', [\App\Http\Controllers\Admin\Gallery\GalleryController::class, 'destroy'])->name('gallery.destroy');

    // FAQ
    Route::get('/faq', [\App\Http\Controllers\Admin\Faq\FaqCategoryController::class, 'index'])->name('faq.index');
    Route::post('/faq/categories', [\App\Http\Controllers\Admin\Faq\FaqCategoryController::class, 'store'])->name('faq.categories.store');
    Route::put('/faq/categories/{faq_category}', [\App\Http\Controllers\Admin\Faq\FaqCategoryController::class, 'update'])->name('faq.categories.update');
    Route::delete('/faq/categories/{faq_category}', [\App\Http\Controllers\Admin\Faq\FaqCategoryController::class, 'destroy'])->name('faq.categories.destroy');
    Route::post('/faq/questions', [\App\Http\Controllers\Admin\Faq\FaqQuestionController::class, 'store'])->name('faq.questions.store');
    Route::put('/faq/questions/{faq_question}', [\App\Http\Controllers\Admin\Faq\FaqQuestionController::class, 'update'])->name('faq.questions.update');
    Route::delete('/faq/questions/{faq_question}', [\App\Http\Controllers\Admin\Faq\FaqQuestionController::class, 'destroy'])->name('faq.questions.destroy');

    // Leads
    Route::get('/leads', [AdminLeadController::class, 'index'])->name('leads.index');
    Route::get('/leads/{lead}', [AdminLeadController::class, 'show'])->name('leads.show');
    Route::patch('/leads/{lead}/status', [AdminLeadController::class, 'updateStatus'])->name('leads.status.update');
    Route::delete('/leads/{lead}', [AdminLeadController::class, 'destroy'])->name('leads.destroy');

    // HR
    Route::get('/hr/staff', function () { return view('admin.hr.staff.index'); })->name('hr.staff.index');
    Route::get('/hr/staff/create', function () { return view('admin.hr.staff.create'); })->name('hr.staff.create');
    Route::get('/hr/staff/{staff}/edit', function () { return view('admin.hr.staff.edit'); })->name('hr.staff.edit');
    Route::resource('/hr/staff', App\Http\Controllers\Admin\HR\StaffController::class)->names('hr.staff');
    Route::resource('hr/managers', App\Http\Controllers\Admin\HR\ManagerController::class)->names('hr.managers');


    
    // Users
    Route::get('/users', [UserController::class, 'index'])->name('users.index');

    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');

    Route::post('/users', [UserController::class, 'store'])->name('users.store');

    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');

    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');

    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

});
require __DIR__.'/auth.php';