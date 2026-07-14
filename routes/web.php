<?php

use Illuminate\Support\Facades\Route;

// Debug routes
require __DIR__.'/debug.php';

// Localization routes
Route::get('/lang/{locale}', [App\Http\Controllers\LanguageController::class, 'switch'])->name('lang.switch');

// Public Routes
Route::middleware(['localization'])->group(function () {
    // Home
    Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    // About
    Route::get('/about', [App\Http\Controllers\AboutController::class, 'index'])->name('about');

    // Services
    Route::get('/services', [App\Http\Controllers\ServiceController::class, 'index'])->name('services');
    Route::get('/services/{slug}', [App\Http\Controllers\ServiceController::class, 'show'])->name('services.show');

    // Technologies
    Route::get('/technologies', [App\Http\Controllers\TechnologyController::class, 'index'])->name('technologies');

    // Portfolio
    Route::get('/portfolio', [App\Http\Controllers\PortfolioController::class, 'index'])->name('portfolio');
    Route::get('/portfolio/{slug}', [App\Http\Controllers\PortfolioController::class, 'show'])->name('portfolio.show');

    // Blog
    Route::get('/blog', [App\Http\Controllers\BlogController::class, 'index'])->name('blog');
    Route::get('/blog/search', [App\Http\Controllers\BlogController::class, 'search'])->name('blog.search');
    Route::get('/blog/category/{category}', [App\Http\Controllers\BlogController::class, 'category'])->name('blog.category');
    Route::get('/blog/{slug}', [App\Http\Controllers\BlogController::class, 'show'])->name('blog.show');

    // Contact
    Route::get('/contact', [App\Http\Controllers\ContactController::class, 'index'])->name('contact');
    Route::post('/contact', [App\Http\Controllers\ContactController::class, 'submit'])->name('contact.submit');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['localization'])->group(function () {
    // Auth
    Route::get('/login', [App\Http\Controllers\Admin\AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Admin\AuthController::class, 'login']);
    Route::post('/logout', [App\Http\Controllers\Admin\AuthController::class, 'logout'])->name('logout');

    // Protected Admin Routes
    Route::middleware('admin')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

        // Profile
        Route::get('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'index'])->name('profile.index');
        Route::post('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
        Route::post('/profile/password', [App\Http\Controllers\Admin\ProfileController::class, 'updatePassword'])->name('profile.update-password');
        Route::delete('/profile/avatar', [App\Http\Controllers\Admin\ProfileController::class, 'deleteAvatar'])->name('profile.delete-avatar');

        // Settings
        Route::get('/settings', [App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings', [App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');
        Route::delete('/settings/image/{type}', [App\Http\Controllers\Admin\SettingsController::class, 'deleteImage'])->name('settings.delete-image');

        // Landing Page Settings
        Route::get('/landing-page-settings', [App\Http\Controllers\Admin\LandingPageSettingController::class, 'index'])->name('landing-page-settings.index');
        Route::post('/landing-page-settings', [App\Http\Controllers\Admin\LandingPageSettingController::class, 'update'])->name('landing-page-settings.update');
        Route::delete('/landing-page-settings/image/{type}', [App\Http\Controllers\Admin\LandingPageSettingController::class, 'deleteImage'])->name('landing-page-settings.delete-image');

        // Sliders
        Route::resource('sliders', App\Http\Controllers\Admin\SliderController::class);

        // Blog
        Route::resource('blog', App\Http\Controllers\Admin\BlogController::class);

        // Services
        Route::resource('services', App\Http\Controllers\Admin\ServiceController::class);

        // Technologies
        Route::resource('technologies', App\Http\Controllers\Admin\TechnologyController::class);
        Route::get('technologies/{technology}/edit-data', [App\Http\Controllers\Admin\TechnologyController::class, 'editData'])->name('technologies.edit-data');

        // Portfolio
        Route::resource('portfolio', App\Http\Controllers\Admin\PortfolioController::class);

        // Team Members
        Route::resource('team-members', App\Http\Controllers\Admin\TeamMemberController::class);

        // Contact Messages
        Route::get('contact-messages', [App\Http\Controllers\Admin\ContactMessageController::class, 'index'])->name('contact-messages.index');
        Route::get('contact-messages/{contactMessage}', [App\Http\Controllers\Admin\ContactMessageController::class, 'show'])->name('contact-messages.show');
        Route::post('contact-messages/{contactMessage}/mark-as-read', [App\Http\Controllers\Admin\ContactMessageController::class, 'markAsRead'])->name('contact-messages.mark-as-read');
        Route::post('contact-messages/{contactMessage}/mark-as-unread', [App\Http\Controllers\Admin\ContactMessageController::class, 'markAsUnread'])->name('contact-messages.mark-as-unread');
        Route::delete('contact-messages/{contactMessage}', [App\Http\Controllers\Admin\ContactMessageController::class, 'destroy'])->name('contact-messages.destroy');
        Route::post('contact-messages/bulk-delete', [App\Http\Controllers\Admin\ContactMessageController::class, 'bulkDelete'])->name('contact-messages.bulk-delete');
    });
});
