<?php

use App\Http\Controllers\Admin\AgeGroupController as AdminAgeGroupController;
use App\Http\Controllers\Admin\CastingCallController as AdminCastingCallController;
use App\Http\Controllers\Admin\CityController as AdminCityController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EnquiryController as AdminEnquiryController;
use App\Http\Controllers\Admin\SuccessStoryController as AdminSuccessStoryController;
use App\Http\Controllers\Admin\TalentController as AdminTalentController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CastingCallController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ShortlistController;
use App\Http\Controllers\TalentController;
use Illuminate\Support\Facades\Route;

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

// G. Centralized Admin Dashboard
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('talent', AdminTalentController::class)->except(['show']);
    Route::patch('talent/{talent}/toggle-publish', [AdminTalentController::class, 'togglePublish'])->name('talent.toggle-publish');
    Route::patch('talent/{talent}/toggle-featured', [AdminTalentController::class, 'toggleFeatured'])->name('talent.toggle-featured');
    Route::delete('talent/gallery/{gallery}', [AdminTalentController::class, 'destroyGallery'])->name('talent.gallery.destroy');

    Route::resource('casting-calls', AdminCastingCallController::class);
    Route::patch('applications/{application}/status', [AdminCastingCallController::class, 'updateApplicationStatus'])->name('applications.status');

    Route::resource('cities', AdminCityController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('age-groups', AdminAgeGroupController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('success-stories', AdminSuccessStoryController::class)->except(['show']);

    Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('users/{user}/toggle-active', [AdminUserController::class, 'toggleActive'])->name('users.toggle-active');

    Route::get('enquiries', [AdminEnquiryController::class, 'index'])->name('enquiries.index');
    Route::patch('enquiries/{enquiry}/status', [AdminEnquiryController::class, 'updateStatus'])->name('enquiries.status');
});
