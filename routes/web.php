<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\InboxController;
use App\Http\Controllers\Admin\RequestController;
use App\Http\Controllers\Admin\SystemController;
use App\Http\Controllers\Admin\UploadController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about/{section?}', 'about')->name('about');
    Route::get('/faqs', 'faqs')->name('faqs');
    foreach (['our-work', 'programmes', 'services', 'products'] as $section) {
        Route::get("/{$section}", 'listing')->defaults('section', $section)->name($section);
        Route::get("/{$section}/{slug}", 'detail')->defaults('section', $section)->name("{$section}.show");
    }
    Route::get('/news', 'news')->name('news');
    Route::get('/news/{slug}', 'post')->name('news.show');
    Route::get('/get-involved', 'getInvolved')->name('get-involved');
    Route::get('/urgent-help', 'urgentHelp')->name('urgent-help');
    foreach (['privacy', 'terms', 'safeguarding'] as $slug) {
        Route::get("/{$slug}", 'page')->defaults('slug', $slug)->name($slug);
    }
    Route::get('/page/{slug}', 'page')->name('page');
    Route::get('/sitemap.xml', 'sitemap');
});

Route::controller(EnquiryController::class)->group(function () {
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'send')->middleware('throttle:5,1')->name('contact.send');
    Route::post('/subscribe', 'subscribe')->middleware('throttle:5,1')->name('subscribe');
    Route::get('/subscribe/confirm/{token}', 'confirm')->name('subscribe.confirm');
    Route::get('/unsubscribe/{token}', 'unsubscribeForm')->name('unsubscribe');
    Route::post('/unsubscribe/{token}', 'unsubscribe');
});

Route::get('/email/confirm/{user}/{hash}', [RegisterController::class, 'confirm'])->middleware('signed')->name('verification.confirm');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:5,1');
    Route::post('/email/resend', [RegisterController::class, 'resend'])->middleware('throttle:3,1')->name('verification.resend');
    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store'])->middleware('throttle:6,1');
    Route::get('/forgot-password', [PasswordController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [PasswordController::class, 'email'])->middleware('throttle:3,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordController::class, 'reset'])->name('password.reset');
    Route::post('/reset-password', [PasswordController::class, 'update'])->name('password.update');
});

Route::middleware(['auth', 'approved'])->group(function () {
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
    Route::get('/account', [AccountController::class, 'index'])->name('account');
    Route::post('/account', [AccountController::class, 'update'])->name('account.update');
    Route::post('/account/requests', [AccountController::class, 'request'])->middleware('throttle:5,1')->name('account.request');
});

Route::middleware(['auth', 'approved', 'staff'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('/signups', [UserController::class, 'signups'])->name('signups');
    Route::post('/users/{user}/approve', [UserController::class, 'approve'])->name('users.approve');
    Route::post('/users/{user}/reject', [UserController::class, 'reject'])->name('users.reject');
    Route::resource('users', UserController::class)->only(['index', 'edit', 'update', 'destroy']);

    Route::get('/requests', [RequestController::class, 'index'])->name('requests.index');
    Route::get('/requests/{serviceRequest}', [RequestController::class, 'show'])->name('requests.show');
    Route::put('/requests/{serviceRequest}', [RequestController::class, 'update'])->name('requests.update');

    Route::get('/messages', [InboxController::class, 'messages'])->name('messages.index');
    Route::get('/messages/{message}', [InboxController::class, 'message'])->name('messages.show');
    Route::delete('/messages/{message}', [InboxController::class, 'destroyMessage'])->name('messages.destroy');
    Route::get('/subscribers', [InboxController::class, 'subscribers'])->name('subscribers.index');
    Route::delete('/subscribers/{subscriber}', [InboxController::class, 'destroySubscriber'])->name('subscribers.destroy');

    Route::controller(ContentController::class)->prefix('content/{resource}')->name('content.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{id}/edit', 'edit')->whereNumber('id')->name('edit');
        Route::put('/{id}', 'update')->whereNumber('id')->name('update');
        Route::delete('/{id}', 'destroy')->whereNumber('id')->name('destroy');
    });

    Route::post('/uploads', UploadController::class)->middleware('throttle:30,1')->name('upload');

    Route::get('/export/{type}', ExportController::class)->name('export');

    Route::middleware('super')->group(function () {
        Route::get('/settings', [SystemController::class, 'settings'])->name('settings');
        Route::put('/settings', [SystemController::class, 'saveSettings'])->name('settings.save');
        Route::get('/logs', [SystemController::class, 'logs'])->name('logs');
    });
});
