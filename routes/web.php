<?php

use App\Http\Controllers\Admin\AgeGroupController as AdminAgeGroupController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\CastingCallController as AdminCastingCallController;
use App\Http\Controllers\Admin\CityController as AdminCityController;
use App\Http\Controllers\Admin\ClientController as AdminClientController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EnquiryController as AdminEnquiryController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\SuccessStoryController as AdminSuccessStoryController;
use App\Http\Controllers\Admin\TalentController as AdminTalentController;
use App\Http\Controllers\Admin\TeamMemberController as AdminTeamMemberController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CastingCallController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ShortlistController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TalentController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Shared hosting fallback for public storage files when symlink cannot be created
Route::get('/storage/{path}', function (string $path) {
    $safePath = ltrim(str_replace('..', '', $path), '/');
    if (! Storage::disk('public')->exists($safePath)) {
        abort(404);
    }

    return response()->file(Storage::disk('public')->path($safePath));
})->where('path', '.*')->name('storage.fallback');

// Dynamic XML Sitemap
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// A. Public Pages
Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/casting-directors', 'castingDirectors')->name('casting-directors');
    Route::get('/our-team', 'ourTeam')->name('our-team');
    Route::get('/success-stories', 'successStories')->name('success-stories');
    Route::get('/faqs', 'faqs')->name('faqs');
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'storeContact')->name('contact.store');
    Route::get('/privacy-policy', 'privacyPolicy')->name('privacy-policy');
    Route::get('/terms-and-conditions', 'terms')->name('terms');

    // Dedicated Pune Service Pages
    Route::prefix('services')->name('services.')->group(function () {
        Route::get('/modelling-portfolio-shoots-pune', fn () => app(PageController::class)->service('modelling-portfolio-shoots-pune'))
            ->name('modelling-portfolio');
        Route::get('/casting-for-brands-pune', fn () => app(PageController::class)->service('casting-for-brands-pune'))
            ->name('casting-brands');
        Route::get('/child-artists-pune', fn () => app(PageController::class)->service('child-artists-pune'))
            ->name('child-artists');
        Route::get('/actors-and-models-pune', fn () => app(PageController::class)->service('actors-and-models-pune'))
            ->name('actors-models');

        // Clean redirects for service strip aliases
        Route::redirect('/portfolio-packages', '/services/modelling-portfolio-shoots-pune', 301)->name('portfolio-packages');
        Route::redirect('/brand-partnerships', '/services/casting-for-brands-pune', 301)->name('brand-partnerships');
    });
});

// B. Talent Directory & Profile
Route::controller(TalentController::class)->prefix('talent')->name('talent.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/male-actors', 'maleActors')->name('male-actors');
    Route::get('/female-actors', 'femaleActors')->name('female-actors');
    Route::get('/models', 'models')->name('models');
    Route::get('/male-models', 'maleModels')->name('male-models');
    Route::get('/female-models', 'femaleModels')->name('female-models');
    Route::get('/child-artists', 'childArtists')->name('child-artists');
    Route::get('/profile/{slug}', 'show')->name('show');
});

// C & D. Shortlist Management System
Route::post('/shortlist/toggle/{talentProfile}', [ShortlistController::class, 'toggle'])->name('shortlist.toggle');
Route::get('/my-shortlist', [ShortlistController::class, 'index'])->name('shortlist.index');
Route::post('/my-shortlist/book', [ShortlistController::class, 'submitBooking'])->name('shortlist.book');

// E. Casting Calls & Auditions
Route::controller(CastingCallController::class)->prefix('casting-calls')->name('casting-calls.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{slug}', 'show')->name('show');
    Route::post('/{slug}/apply', 'apply')->name('apply');
});

// E2. Blog & Insights
Route::controller(BlogController::class)->prefix('blog')->name('blog.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{slug}', 'show')->name('show');
});

// F. Authentication & User Account Dashboards
Route::middleware('guest')->controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login')->name('login.store');
    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register', 'register')->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->controller(DashboardController::class)->group(function () {
    Route::get('/dashboard', 'index')->name('dashboard');
    Route::put('/dashboard/talent-profile', 'updateTalentProfile')->name('dashboard.talent-profile.update');
    Route::delete('/dashboard/gallery/{gallery}', 'deleteGalleryPhoto')->name('dashboard.gallery.destroy');
    Route::put('/dashboard/account', 'updateAccount')->name('dashboard.account.update');
});

// G. Centralized Full-Control Admin Dashboard
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('talent', AdminTalentController::class)->except(['show']);
    Route::patch('talent/{talent}/toggle-publish', [AdminTalentController::class, 'togglePublish'])->name('talent.toggle-publish');
    Route::patch('talent/{talent}/toggle-featured', [AdminTalentController::class, 'toggleFeatured'])->name('talent.toggle-featured');
    Route::patch('talent/gallery/{gallery}/order', [AdminTalentController::class, 'updateGalleryOrder'])->name('talent.gallery.order');
    Route::delete('talent/gallery/{gallery}', [AdminTalentController::class, 'destroyGallery'])->name('talent.gallery.destroy');

    Route::resource('casting-calls', AdminCastingCallController::class);
    Route::patch('applications/{application}/status', [AdminCastingCallController::class, 'updateApplicationStatus'])->name('applications.status');

    Route::resource('success-stories', AdminSuccessStoryController::class)->except(['show']);
    Route::patch('success-stories/{success_story}/toggle-publish', [AdminSuccessStoryController::class, 'togglePublish'])->name('success-stories.toggle-publish');

    Route::resource('team', AdminTeamMemberController::class)->except(['show']);
    Route::patch('team/{team}/toggle-active', [AdminTeamMemberController::class, 'toggleActive'])->name('team.toggle-active');

    Route::resource('faqs', AdminFaqController::class)->except(['show']);
    Route::patch('faqs/{faq}/toggle-active', [AdminFaqController::class, 'toggleActive'])->name('faqs.toggle-active');

    Route::resource('testimonials', AdminTestimonialController::class)->except(['show']);
    Route::patch('testimonials/{testimonial}/toggle-active', [AdminTestimonialController::class, 'toggleActive'])->name('testimonials.toggle-active');

    Route::put('clients/settings', [AdminClientController::class, 'updateSettings'])->name('clients.settings');
    Route::resource('clients', AdminClientController::class)->except(['show']);
    Route::patch('clients/{client}/toggle-active', [AdminClientController::class, 'toggleActive'])->name('clients.toggle-active');

    Route::resource('blogs', AdminBlogController::class)->except(['show']);
    Route::patch('blogs/{blog}/toggle-status', [AdminBlogController::class, 'toggleStatus'])->name('blogs.toggle-status');

    Route::get('pages', [AdminPageController::class, 'index'])->name('pages.index');
    Route::get('pages/{page}/edit', [AdminPageController::class, 'edit'])->name('pages.edit');
    Route::put('pages/{page}', [AdminPageController::class, 'update'])->name('pages.update');

    Route::get('settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [AdminSettingController::class, 'update'])->name('settings.update');

    Route::resource('cities', AdminCityController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('age-groups', AdminAgeGroupController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::resource('users', AdminUserController::class)->except(['show']);
    Route::patch('users/{user}/toggle-active', [AdminUserController::class, 'toggleActive'])->name('users.toggle-active');

    Route::get('enquiries', [AdminEnquiryController::class, 'index'])->name('enquiries.index');
    Route::patch('enquiries/{enquiry}/status', [AdminEnquiryController::class, 'updateStatus'])->name('enquiries.status');
    Route::delete('enquiries/{enquiry}', [AdminEnquiryController::class, 'destroy'])->name('enquiries.destroy');
});
